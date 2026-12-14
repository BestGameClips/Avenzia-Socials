<?php

namespace App\Http\Controllers;

use App\Services\Installation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class InstallController extends Controller
{
    private const STEPS = ['Bienvenue', 'Prérequis', 'Dépendances', 'Base de données', 'Instance', 'Fondateur', 'Services', 'Modules', 'Finalisation'];

    public function show(Request $request)
    {
        abort_if(config('avenzia.installed'), 404);
        abort_unless(config('app.key') && is_string(config('avenzia.setup_secret')) &&
            strlen(config('avenzia.setup_secret')) >= 32, 503, 'Configurez APP_KEY et AVENZIA_SETUP_TOKEN avant d’utiliser cet assistant.');
        $step = (int) $request->session()->get('install.step', 1);

        return response()->view('install', [
            'step' => $step,
            'steps' => self::STEPS,
            'checks' => Installation::checks(),
        ])->header('Cache-Control', 'no-store');
    }

    public function advance(Request $request)
    {
        abort_if(config('avenzia.installed'), 404);
        $session = $request->session();
        $step = (int) $session->get('install.step', 1);
        abort_unless((int) $request->input('step') === $step, 409);

        if ($step === 1) {
            $secret = config('avenzia.setup_secret');
            $token = $request->validate(['token' => ['required', 'string', 'max:512']])['token'];
            if (! is_string($secret) || strlen($secret) < 32 || ! hash_equals($secret, $token)) {
                throw ValidationException::withMessages(['installation' => 'Jeton d’installation invalide.']);
            }
            $session->regenerate();
        } elseif (in_array($step, [2, 3], true)) {
            if (in_array(false, Installation::checks(), true)) {
                throw ValidationException::withMessages(['installation' => 'Corrigez les prérequis signalés.']);
            }
        } elseif ($step === 4) {
            $database = $request->validate([
                'db_host' => ['required', 'regex:/\A[A-Za-z0-9.:-]{1,253}\z/'],
                'db_port' => ['required', 'integer', 'between:1,65535'],
                'db_name' => ['required', 'regex:/\A[A-Za-z0-9_]{1,64}\z/'],
                'db_user' => ['required', 'string', 'max:128'],
                'db_password' => ['required', 'string', 'max:512'],
            ]);
            config(['database.connections.setup' => Installation::connection($database)]);
            try {
                DB::connection('setup')->getPdo();
            } catch (Throwable) {
                throw ValidationException::withMessages(['installation' => 'Connexion MySQL/MariaDB impossible. Vérifiez l’hôte, la base et les identifiants.']);
            } finally {
                DB::purge('setup');
            }
            $session->put('install.database', Crypt::encrypt($database));
        } elseif ($step === 5) {
            $site = $request->validate(['name' => 'required|string|max:64', 'url' => 'required|url:http,https|max:255']);
            $parts = parse_url($site['url']);
            if (isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) ||
                isset($parts['fragment']) || ! in_array($parts['path'] ?? '', ['', '/'], true) ||
                ($parts['scheme'] !== 'https' && ! app()->environment(['local', 'testing']))) {
                throw ValidationException::withMessages(['url' => 'Indiquez l’origine HTTPS publique, sans chemin.']);
            }
            $site['url'] = rtrim($site['url'], '/');
            $site['registration'] = $request->boolean('registration');
            $session->put('install.site', $site);
        } elseif ($step === 6) {
            $founder = $request->validate([
                'name' => 'required|string|max:64',
                'username' => 'required|alpha_dash:ascii|max:32|min:3',
                'email' => 'required|email|max:254',
                'password' => ['required', 'confirmed', 'max:128', Password::min(12)],
            ]);
            $founder['email'] = strtolower($founder['email']);
            $founder['username'] = strtolower($founder['username']);
            $session->put('install.founder', Crypt::encrypt($founder));
        } elseif ($step === 9) {
            try {
                Installation::install(
                    Crypt::decrypt($session->get('install.database')),
                    $session->get('install.site'),
                    Crypt::decrypt($session->get('install.founder')),
                );
            } catch (\RuntimeException $error) {
                $safe = ['Choisissez une base de données vide et dédiée.', 'Reprenez les identifiants du fondateur saisis lors de la première tentative.'];
                throw ValidationException::withMessages(['installation' => in_array($error->getMessage(), $safe, true)
                    ? $error->getMessage() : 'Installation interrompue. Vérifiez les permissions et la connexion à la base.']);
            } catch (Throwable) {
                throw ValidationException::withMessages(['installation' => 'Installation interrompue. Vérifiez les permissions et la connexion à la base.']);
            }
            $session->invalidate();

            return redirect('/');
        }

        $session->put('install.step', $step + 1);

        return redirect('/install');
    }
}
