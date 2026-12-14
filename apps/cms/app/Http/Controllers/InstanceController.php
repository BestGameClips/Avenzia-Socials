<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstanceController extends Controller
{
    private function capabilities(): array
    {
        return [
            'messaging' => true,
            'communities' => true,
            'voice' => false,
            'video' => false,
            'bots' => false,
            'realtime' => 'polling',
        ];
    }

    public function discovery(): array
    {
        return [
            'name' => config('avenzia.name'),
            'api_version' => '1',
            'instance_version' => config('avenzia.version'),
            'api_url' => url('/api/v1'),
            'websocket_url' => null,
            'registration_enabled' => config('avenzia.registration'),
            'capabilities' => $this->capabilities(),
        ];
    }

    public function status(): array
    {
        DB::select('SELECT 1');

        return ['status' => 'ok'];
    }

    public function version(): array
    {
        return ['version' => config('avenzia.version'), 'api_version' => '1'];
    }

    public function publicConfig(): array
    {
        return $this->discovery();
    }

    public function releases(): array
    {
        return ['current_instance' => config('avenzia.version'), 'releases' => []];
    }

    public function panel(Request $request): array
    {
        abort_unless($request->user()->founder, 403);

        return [
            'accounts' => User::count(),
            'messages' => Message::where('deleted', false)->count(),
            'communities' => DB::table('communities')->count(),
            ...$this->version(),
        ];
    }
}
