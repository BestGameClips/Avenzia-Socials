<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\SocialAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    public function index(Request $request): array
    {
        $rows = DB::table('communities')->whereIn('id', DB::table('community_members')
            ->select('community_id')->where('user_id', $request->user()->id))->orderBy('id')->cursorPaginate(50);

        return ['data' => $rows->items(), 'next_cursor' => $rows->nextCursor()?->encode()];
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:64', 'description' => 'nullable|string|max:320']);
        $id = $request->user()->id;
        $community = DB::transaction(function () use ($data, $id) {
            $community = DB::table('communities')->insertGetId([
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'owner_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('community_members')->insert(['community_id' => $community, 'user_id' => $id]);
            Conversation::create(['community_id' => $community, 'name' => 'général']);

            return DB::table('communities')->find($community);
        });

        return response()->json($community, 201);
    }

    public function channel(Request $request, int $community)
    {
        $id = $request->user()->id;
        $this->owner($id, $community);
        $data = $request->validate(['name' => 'required|string|max:64']);
        $row = Conversation::firstOrCreate(['community_id' => $community, 'name' => $data['name']]);

        return response()->json(['id' => $row->id, 'name' => $row->name, 'community_id' => $community], $row->wasRecentlyCreated ? 201 : 200);
    }

    public function invite(Request $request, int $community): array
    {
        $this->owner($request->user()->id, $community);
        $code = Str::random(32);
        $expires = now()->addDay();
        DB::table('community_invites')->insert([
            'community_id' => $community,
            'digest' => hash('sha256', $code),
            'expires_at' => $expires,
        ]);

        return ['code' => $code, 'expires_at' => $expires->toISOString()];
    }

    public function join(Request $request): array
    {
        $data = $request->validate(['code' => 'required|alpha_num:ascii|size:32']);
        $invite = DB::table('community_invites')->where('digest', hash('sha256', $data['code']))->where('expires_at', '>', now())->first();
        abort_unless($invite, 404, 'Invitation invalide ou expirée.');
        DB::table('community_members')->insertOrIgnore(['community_id' => $invite->community_id, 'user_id' => $request->user()->id]);

        return ['community_id' => $invite->community_id];
    }

    private function owner(int $user, int $community): void
    {
        abort_unless(SocialAccess::member($user, $community), 404);
        abort_unless((int) DB::table('communities')->where('id', $community)->value('owner_id') === $user, 403);
    }
}
