<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AccountController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $device = $this->device($request);

        return $this->token($this->create($request), $device, 201);
    }

    public function login(Request $request): JsonResponse
    {
        $device = $this->device($request);

        return $this->token($this->authenticate($request), $device);
    }

    public function registerWeb(Request $request): JsonResponse
    {
        return $this->session($request, $this->create($request), 201);
    }

    public function loginWeb(Request $request): JsonResponse
    {
        return $this->session($request, $this->authenticate($request));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 400);
        $token->delete();

        return response()->json(null, 204);
    }

    public function logoutWeb(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(null, 204);
    }

    public function me(Request $request): array
    {
        return $request->user()->profile(true);
    }

    public function update(Request $request): array
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:64',
            'bio' => 'sometimes|nullable|string|max:320',
            'theme' => ['sometimes', Rule::in(['dark', 'light', 'amoled', 'system', 'glass'])],
        ]);
        if (array_key_exists('bio', $data)) {
            $data['bio'] ??= '';
        }
        $user->update($data);

        return $user->profile(true);
    }

    private function create(Request $request): User
    {
        abort_unless(config('avenzia.registration'), 403, 'Les inscriptions sont fermées.');
        $this->normalize($request);
        $data = $request->validate([
            'name' => 'required|string|max:64',
            'username' => 'required|alpha_dash:ascii|max:32|min:3|unique:users',
            'email' => 'required|email|max:254|unique:users',
            'password' => ['required', 'string', 'max:128', Password::min(12)],
        ]);

        try {
            return User::create($data)->refresh();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'Cette adresse ou ce pseudo est déjà utilisé.']);
        }
    }

    private function authenticate(Request $request): User
    {
        $this->normalize($request);
        $data = $request->validate(['email' => 'required|email|max:254', 'password' => 'required|string|max:128']);
        $user = User::where('email', $data['email'])->first();
        $defaultHash = '$argon2id$v=19$m=65536,t=4,p=1$Y0pNRkw1LmJMYXVHVkViag$oWvOKZj0NfrEizdO5xZl5haRhtHDUC938VFv2a1PiX0';
        if (! Hash::check($data['password'], $user?->password ?? $defaultHash) || ! $user) {
            throw ValidationException::withMessages(['email' => 'Identifiants invalides.']);
        }
        if (Hash::needsRehash($user->password)) {
            $user->update(['password' => $data['password']]);
        }

        return $user;
    }

    private function normalize(Request $request): void
    {
        foreach (['email', 'username'] as $key) {
            if (is_string($request->input($key))) {
                $request->merge([$key => strtolower($request->input($key))]);
            }
        }
    }

    private function session(Request $request, User $user, int $status = 200): JsonResponse
    {
        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return response()->json(['user' => $user->profile(true), 'csrf' => csrf_token()], $status);
    }

    private function device(Request $request): string
    {
        return $request->validate(['device' => 'required|string|max:80'])['device'];
    }

    private function token(User $user, string $device, int $status = 200): JsonResponse
    {
        return response()->json([
            'user' => $user->profile(true),
            'token' => $user->createToken($device)->plainTextToken,
        ], $status)->header('Cache-Control', 'no-store');
    }
}
