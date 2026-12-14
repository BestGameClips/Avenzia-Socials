<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\SocialAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function history(Request $request, Conversation $conversation): array
    {
        $params = $request->validate(['before' => 'sometimes|integer|min:1', 'limit' => 'sometimes|integer|between:1,100']);

        return DB::transaction(function () use ($request, $conversation, $params) {
            $locked = Conversation::lockForUpdate()->findOrFail($conversation->id);
            SocialAccess::authorize($locked, $request->user()->id);
            $limit = $params['limit'] ?? 50;
            $rows = $locked->messages()->with('author')->orderByDesc('id')
                ->when(isset($params['before']), fn ($query) => $query->where('id', '<', $params['before']))
                ->limit($limit + 1)->get();
            $page = $rows->take($limit);

            return [
                'data' => $page->reverse()->map->payload()->values(),
                'before' => $rows->count() > $limit ? $page->last()->id : null,
                'cursor' => (int) DB::table('message_events')->where('conversation_id', $locked->id)->max('id'),
            ];
        }, 3);
    }

    public function sync(Request $request, Conversation $conversation): array
    {
        SocialAccess::authorize($conversation, $request->user()->id);
        $params = $request->validate(['cursor' => 'required|integer|min:0']);
        $events = DB::table('message_events')->where('conversation_id', $conversation->id)
            ->where('id', '>', $params['cursor'])->orderBy('id')->limit(101)->get();
        $page = $events->take(100);
        $messages = $conversation->messages()->with('author')->whereIn('id', $page->pluck('message_id')->unique())
            ->orderBy('id')->get()->map->payload();

        return [
            'data' => $messages,
            'cursor' => (int) ($page->last()?->id ?? $params['cursor']),
            'has_more' => $events->count() > 100,
        ];
    }

    public function store(Request $request, Conversation $conversation)
    {
        $data = $request->validate(['body' => 'required|string|max:4000', 'client_id' => 'required|uuid']);
        $id = $request->user()->id;

        return DB::transaction(function () use ($conversation, $data, $id) {
            if (! $conversation->community_id) {
                SocialAccess::lockPair($conversation->low_id, $conversation->high_id);
            }
            $locked = Conversation::lockForUpdate()->findOrFail($conversation->id);
            SocialAccess::authorize($locked, $id, true);
            $message = $locked->messages()->where(['author_id' => $id, 'client_id' => strtolower($data['client_id'])])->first();
            if ($message) {
                return response()->json($message->payload());
            }
            $message = $locked->messages()->create([
                'author_id' => $id,
                'client_id' => strtolower($data['client_id']),
                'body' => $data['body'],
            ]);
            $this->event($message);

            return response()->json($message->payload(), 201);
        }, 3);
    }

    public function update(Request $request, Conversation $conversation, int $message): array
    {
        $data = $request->validate(['body' => 'required|string|max:4000', 'revision' => 'required|integer|min:1']);

        return $this->mutate($request, $conversation, $message, $data['body'], (int) $data['revision']);
    }

    public function destroy(Request $request, Conversation $conversation, int $message): array
    {
        return $this->mutate($request, $conversation, $message, null, null);
    }

    private function mutate(Request $request, Conversation $conversation, int $message, ?string $body, ?int $revision): array
    {
        $id = $request->user()->id;

        return DB::transaction(function () use ($conversation, $message, $id, $body, $revision) {
            if (! $conversation->community_id) {
                SocialAccess::lockPair($conversation->low_id, $conversation->high_id);
            }
            $locked = Conversation::lockForUpdate()->findOrFail($conversation->id);
            SocialAccess::authorize($locked, $id, $body !== null);
            $row = $locked->messages()->findOrFail($message);
            abort_unless((int) $row->author_id === $id, 403);
            if ($row->deleted) {
                abort_if($body !== null, 410);

                return $row->payload();
            }
            abort_if($revision !== null && $row->revision !== $revision, 409, 'Le message a déjà changé.');
            $row->forceFill(['body' => $body ?? '', 'deleted' => $body === null, 'revision' => $row->revision + 1])->save();
            $this->event($row);

            return $row->payload();
        }, 3);
    }

    private function event(Message $message): void
    {
        DB::table('message_events')->insert(['conversation_id' => $message->conversation_id, 'message_id' => $message->id]);
    }
}
