<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class Installation
{
    public static function connection(array $database): array
    {
        return [
            'driver' => 'mysql',
            'host' => $database['db_host'],
            'port' => $database['db_port'],
            'database' => $database['db_name'],
            'username' => $database['db_user'],
            'password' => $database['db_password'],
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'options' => [\PDO::ATTR_TIMEOUT => 5],
        ];
    }

    public static function checks(): array
    {
        $checks = ['PHP 8.3+' => PHP_VERSION_ID >= 80300, 'Argon2id' => defined('PASSWORD_ARGON2ID')];
        foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pdo_mysql', 'session', 'tokenizer', 'xml'] as $extension) {
            $checks['PHP '.$extension] = extension_loaded($extension);
        }

        return $checks + [
            'Dépendances Composer' => is_file(base_path('vendor/autoload.php')),
            'Ressources Web' => is_file(public_path('studio/app.js')),
            'Stockage accessible en écriture' => is_writable(storage_path('app/private')) && is_writable(storage_path('framework/sessions')),
            'Cache Laravel accessible en écriture' => is_writable(base_path('bootstrap/cache')),
        ];
    }

    public static function install(array $database, array $site, array $founder): void
    {
        $target = storage_path('app/private/instance.json');
        $lock = fopen($target.'.lock', 'c');
        if (! $lock || ! flock($lock, LOCK_EX)) {
            throw new RuntimeException('Verrou d’installation indisponible.');
        }

        $temporary = null;
        try {
            abort_if(is_file($target), 409, 'Instance déjà installée.');
            config(['database.connections.mysql' => self::connection($database)]);
            DB::purge('mysql');
            DB::setDefaultConnection('mysql');
            $connection = DB::connection();
            $existing = $connection->getSchemaBuilder()->getTables($database['db_name']);
            $fingerprint = hash('sha256', implode('|', [$database['db_host'], $database['db_port'], $database['db_name']]));
            $journal = storage_path('app/private/install-'.$fingerprint.'.pending');
            if ($existing && ! is_file($journal)) {
                throw new RuntimeException('Choisissez une base de données vide et dédiée.');
            }
            if (! is_file($journal) && file_put_contents($journal, 'pending', LOCK_EX) === false) {
                throw new RuntimeException('Impossible de préparer le journal d’installation.');
            }
            if (Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]) !== 0) {
                throw new RuntimeException('Les migrations ont échoué.');
            }

            $temporary = tempnam(dirname($target), 'avenzia-');
            if ($temporary === false || ! chmod($temporary, 0600)) {
                throw new RuntimeException('Impossible de sécuriser la configuration.');
            }
            $instance = $site + [
                'database' => $database,
                'key' => 'base64:'.base64_encode(random_bytes(32)),
            ];
            if (file_put_contents($temporary, json_encode($instance, JSON_THROW_ON_ERROR)) === false) {
                throw new RuntimeException('Écriture de la configuration impossible.');
            }

            DB::transaction(function () use ($founder) {
                $user = User::where('founder', true)->first();
                if ($user) {
                    if ($user->email !== $founder['email'] || $user->username !== $founder['username'] ||
                        ! Hash::check($founder['password'], $user->password)) {
                        throw new RuntimeException('Reprenez les identifiants du fondateur saisis lors de la première tentative.');
                    }

                    return;
                }
                abort_if(User::exists(), 409, 'La base contient déjà des comptes.');
                $user = new User($founder);
                $user->founder = true;
                $user->save();
            });

            if (! rename($temporary, $target)) {
                throw new RuntimeException('Publication de la configuration impossible.');
            }
        } finally {
            if ($temporary && is_file($temporary)) {
                unlink($temporary);
            }
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
