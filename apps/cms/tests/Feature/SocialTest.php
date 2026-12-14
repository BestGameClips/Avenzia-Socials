<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SocialTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $username): array
    {
        $email = $username.'@example.net';
        $body = ['email' => $email, 'password' => 'A distinct test passphrase', 'device' => 'integration'];
        $profile = $this->postJson('/api/v1/auth/register', $body + ['username' => $username, 'name' => ucfirst($username)])
            ->assertCreated()->json('user');
        $this->assertStringStartsWith('$argon2id$', User::findOrFail($profile['id'])->password);
        $token = $this->postJson('/api/v1/auth/login', $body)->assertOk()->json('token');

        return [$profile, $token];
    }

    private function asToken(string $token): self
    {
        // Each call simulates an independent native request and guard.
        $this->app['auth']->forgetGuards();

        return $this->withToken($token);
    }

    public function test_private_messaging_between_accounts_with_retry_sync_and_access_checks(): void
    {
        [$alice, $aliceToken] = $this->account('alice');
        [$bob, $bobToken] = $this->account('bob');
        [, $eveToken] = $this->account('eve');
        $this->asToken($aliceToken)->postJson('/api/v1/friends', ['username' => 'BOB'])->assertOk()->assertJsonPath('state', 'outgoing');
        $this->asToken($aliceToken)->patchJson('/api/v1/friends/'.$bob['id'])->assertNotFound();
        $this->asToken($bobToken)->getJson('/api/v1/friends')->assertOk()->assertJsonPath('data.0.state', 'incoming');
        $this->asToken($bobToken)->patchJson('/api/v1/friends/'.$alice['id'])->assertNoContent();
        $chat = $this->asToken($aliceToken)->postJson('/api/v1/conversations', ['user_id' => $bob['id']])->assertOk()->json('id');
        $route = "/api/v1/conversations/$chat/messages";
        $sync = "/api/v1/conversations/$chat/sync?cursor=";
        $firstCursor = $this->asToken($bobToken)->getJson($route)->assertOk()->assertJsonPath('data', [])->json('cursor');

        $input = ['body' => 'Message enregistré', 'client_id' => (string) Str::uuid()];
        $message = $this->asToken($aliceToken)->postJson($route, $input)->assertCreated()->json('id');
        $this->asToken($aliceToken)->postJson($route, $input)->assertOk()->assertJsonPath('id', $message);
        $this->asToken($eveToken)->getJson($route)->assertNotFound();
        $this->asToken($eveToken)->getJson($sync.$firstCursor)->assertNotFound();
        $this->asToken($bobToken)->patchJson($route.'/'.$message, ['body' => 'Autre texte', 'revision' => 1])->assertForbidden();
        $cursor = $this->asToken($bobToken)->getJson($sync.$firstCursor)->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.body', $input['body'])->json('cursor');

        $this->asToken($aliceToken)->patchJson($route.'/'.$message, ['body' => 'Corrigé', 'revision' => 1])
            ->assertOk()->assertJsonPath('revision', 2);
        $this->asToken($aliceToken)->patchJson($route.'/'.$message, ['body' => 'Conflit', 'revision' => 1])->assertConflict();
        $this->asToken($bobToken)->getJson($sync.$cursor)->assertOk()->assertJsonPath('data.0.body', 'Corrigé');
        $this->asToken($aliceToken)->deleteJson($route.'/'.$message)->assertOk()->assertJsonPath('deleted', true)->assertJsonPath('body', '');
        $this->asToken($bobToken)->putJson('/api/v1/blocks/'.$alice['id'])->assertNoContent();
        $this->asToken($aliceToken)->getJson('/api/v1/conversations')->assertOk()->assertJsonCount(0, 'data');
        $this->asToken($aliceToken)->postJson($route, ['body' => 'Bloqué', 'client_id' => (string) Str::uuid()])->assertForbidden();
        $this->asToken($aliceToken)->postJson('/api/v1/friends', ['username' => 'bob'])->assertNotFound();
    }

    public function test_profile_settings_token_revocation_and_founder_authorization(): void
    {
        [$alice, $token] = $this->account('alice');
        $this->asToken($token)->patchJson('/api/v1/users/me', ['theme' => 'amoled', 'bio' => 'Bonjour', 'founder' => true])
            ->assertOk()->assertJsonPath('theme', 'amoled')->assertJsonPath('founder', false);
        $this->asToken($token)->getJson('/api/v1/panel')->assertForbidden();
        User::whereKey($alice['id'])->update(['founder' => true]);
        $this->asToken($token)->getJson('/api/v1/panel')->assertOk()->assertJsonPath('accounts', 1);
        $this->asToken($token)->postJson('/api/v1/auth/logout')->assertNoContent();
        $this->asToken($token)->getJson('/api/v1/users/me')->assertUnauthorized();
    }

    public function test_private_community_requires_invite_and_owner_may_add_channels(): void
    {
        [, $owner] = $this->account('owner');
        [, $member] = $this->account('member');
        $community = $this->asToken($owner)->postJson('/api/v1/communities', ['name' => 'Projet'])
            ->assertCreated()->json('id');
        $channel = $this->asToken($owner)->postJson("/api/v1/communities/$community/channels", ['name' => 'projet'])
            ->assertCreated()->json('id');
        $this->asToken($member)->getJson("/api/v1/conversations/$channel/messages")->assertNotFound();
        $this->asToken($member)->postJson("/api/v1/communities/$community/invites")->assertNotFound();
        $code = $this->asToken($owner)->postJson("/api/v1/communities/$community/invites")->assertOk()->json('code');
        $this->asToken($member)->postJson('/api/v1/invites/join', ['code' => $code])->assertOk();
        $this->asToken($member)->postJson("/api/v1/communities/$community/channels", ['name' => 'autre'])->assertForbidden();
        $this->asToken($member)->getJson("/api/v1/conversations/$channel/messages")->assertOk();
    }

    public function test_web_session_uses_the_same_account_and_revokes_locally(): void
    {
        $this->account('alice');
        $this->postJson('/session/login', ['email' => 'alice@example.net', 'password' => 'A distinct test passphrase'])
            ->assertOk()->assertJsonPath('user.username', 'alice')->assertJsonMissingPath('token');
        $this->getJson('/api/v1/users/me')->assertOk()->assertJsonPath('username', 'alice');
        $this->postJson('/session/logout')->assertNoContent();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/users/me')->assertUnauthorized();
    }
}
