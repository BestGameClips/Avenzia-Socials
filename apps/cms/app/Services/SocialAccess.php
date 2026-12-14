<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SocialAccess
{
    public static function pair(int $first, int $second): array
    {
        return ['low_id' => min($first, $second), 'high_id' => max($first, $second)];
    }

    public static function lockPair(int $first, int $second): void
    {
        User::whereIn('id', [$first, $second])->orderBy('id')->lockForUpdate()->get(['id']);
    }

    public static function blocked(int $first, int $second): bool
    {
        return DB::table('blocks')->where(function ($query) use ($first, $second) {
            $query->where(['user_id' => $first, 'blocked_id' => $second])
                ->orWhere(['user_id' => $second, 'blocked_id' => $first]);
        })->exists();
    }

    public static function member(int $user, int $community): bool
    {
        return DB::table('community_members')->where(['user_id' => $user, 'community_id' => $community])->exists();
    }

    public static function authorize(Conversation $conversation, int $user, bool $write = false): void
    {
        if ($conversation->community_id) {
            abort_unless(self::member($user, $conversation->community_id), 404);

            return;
        }

        abort_unless(in_array($user, [(int) $conversation->low_id, (int) $conversation->high_id], true), 404);
        abort_if(self::blocked($conversation->low_id, $conversation->high_id), 403);
        if ($write) {
            abort_unless(DB::table('friendships')->where(self::pair($conversation->low_id, $conversation->high_id))
                ->where('accepted', true)->exists(), 403, 'Cette conversation nécessite une amitié acceptée.');
        }
    }
}
