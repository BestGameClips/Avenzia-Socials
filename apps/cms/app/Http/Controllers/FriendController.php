<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SocialAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FriendController extends Controller
{
    public function index(Request $request): array
    {
        $id = $request->user()->id;
        $rows = DB::table('friendships')->where('low_id', $id)->orWhere('high_id', $id)->orderByDesc('id')
            ->cursorPaginate(50);
        $people = User::findMany($rows->getCollection()->map(fn ($row) => $row->low_id === $id ? $row->high_id : $row->low_id))->keyBy('id');

        return [
            'data' => $rows->getCollection()->map(fn ($row) => [
                'user' => $people[$row->low_id === $id ? $row->high_id : $row->low_id]->profile(),
                'state' => $row->accepted ? 'accepted' : ($row->requester_id === $id ? 'outgoing' : 'incoming'),
            ])->values(),
            'next_cursor' => $rows->nextCursor()?->encode(),
        ];
    }

    public function requestFriend(Request $request): array
    {
        $data = $request->validate(['username' => 'required|alpha_dash:ascii|max:32']);
        $target = User::where('username', strtolower($data['username']))->firstOrFail();
        $id = $request->user()->id;
        abort_if($id === $target->id, 422, 'Sélectionnez un autre membre.');

        return DB::transaction(function () use ($id, $target) {
            SocialAccess::lockPair($id, $target->id);
            abort_if(SocialAccess::blocked($id, $target->id), 404);
            $pair = SocialAccess::pair($id, $target->id);
            DB::table('friendships')->insertOrIgnore($pair + [
                'requester_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $row = DB::table('friendships')->where($pair)->first();

            return ['user' => $target->profile(), 'state' => $row->accepted ? 'accepted' : ($row->requester_id === $id ? 'outgoing' : 'incoming')];
        }, 3);
    }

    public function accept(Request $request, User $user)
    {
        $id = $request->user()->id;
        $updated = DB::transaction(function () use ($id, $user) {
            SocialAccess::lockPair($id, $user->id);
            abort_if(SocialAccess::blocked($id, $user->id), 404);

            return DB::table('friendships')->where(SocialAccess::pair($id, $user->id))
                ->where('requester_id', $user->id)->where('accepted', false)
                ->update(['accepted' => true, 'updated_at' => now()]);
        }, 3);
        abort_unless($updated, 404);

        return response()->noContent();
    }

    public function remove(Request $request, User $user)
    {
        DB::transaction(function () use ($request, $user) {
            $id = $request->user()->id;
            SocialAccess::lockPair($id, $user->id);
            DB::table('friendships')->where(SocialAccess::pair($id, $user->id))->delete();
        }, 3);

        return response()->noContent();
    }

    public function block(Request $request, User $user)
    {
        $id = $request->user()->id;
        abort_if($id === $user->id, 422);
        DB::transaction(function () use ($id, $user) {
            SocialAccess::lockPair($id, $user->id);
            DB::table('blocks')->insertOrIgnore(['user_id' => $id, 'blocked_id' => $user->id]);
            DB::table('friendships')->where(SocialAccess::pair($id, $user->id))->delete();
        }, 3);

        return response()->noContent();
    }

    public function blocks(Request $request): array
    {
        $rows = DB::table('blocks')->where('user_id', $request->user()->id)->orderBy('blocked_id')->cursorPaginate(50);
        $people = User::findMany($rows->getCollection()->pluck('blocked_id'))->keyBy('id');

        return ['data' => $rows->getCollection()->map(fn ($row) => $people[$row->blocked_id]->profile()), 'next_cursor' => $rows->nextCursor()?->encode()];
    }

    public function unblock(Request $request, User $user)
    {
        DB::transaction(function () use ($request, $user) {
            $id = $request->user()->id;
            SocialAccess::lockPair($id, $user->id);
            DB::table('blocks')->where(['user_id' => $id, 'blocked_id' => $user->id])->delete();
        }, 3);

        return response()->noContent();
    }
}
