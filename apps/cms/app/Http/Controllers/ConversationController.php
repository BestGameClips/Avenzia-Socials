<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\SocialAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    public function index(Request $request): array
    {
        $id = $request->user()->id;
        $communities = DB::table('community_members')->select('community_id')->where('user_id', $id);
        $rows = Conversation::query()->with(['low', 'high'])
            ->where(function ($query) use ($id, $communities) {
                $query->whereIn('community_id', $communities)
                    ->orWhere(function ($direct) use ($id) {
                        $direct->where(fn ($pair) => $pair->where('low_id', $id)->orWhere('high_id', $id))
                            ->whereNotExists(function ($block) {
                                $block->selectRaw('1')->from('blocks')
                                    ->where(function ($pair) {
                                        $pair->where(fn ($direction) => $direction->whereColumn('user_id', 'low_id')->whereColumn('blocked_id', 'high_id'))
                                            ->orWhere(fn ($direction) => $direction->whereColumn('user_id', 'high_id')->whereColumn('blocked_id', 'low_id'));
                                    });
                            });
                    });
            })->orderByDesc('id')->cursorPaginate(50);

        return ['data' => $rows->getCollection()->map(fn ($row) => $this->payload($row, $id)), 'next_cursor' => $rows->nextCursor()?->encode()];
    }

    public function direct(Request $request): array
    {
        $data = $request->validate(['user_id' => 'required|integer|exists:users,id']);
        $id = $request->user()->id;
        $target = (int) $data['user_id'];
        abort_if($id === $target, 422);

        $conversation = DB::transaction(function () use ($id, $target) {
            SocialAccess::lockPair($id, $target);
            $pair = SocialAccess::pair($id, $target);
            abort_if(SocialAccess::blocked($id, $target), 404);
            abort_unless(DB::table('friendships')->where($pair)->where('accepted', true)->exists(), 403);

            return Conversation::firstOrCreate($pair);
        }, 3);

        return $this->payload($conversation, $id);
    }

    public function payload(Conversation $conversation, int $user): array
    {
        $peer = $conversation->community_id ? null : ((int) $conversation->low_id === $user ? $conversation->high : $conversation->low);

        return [
            'id' => $conversation->id,
            'name' => $conversation->name ?? $peer?->name,
            'community_id' => $conversation->community_id,
            'peer' => $peer?->profile(),
        ];
    }
}
