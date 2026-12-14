<?php

namespace App\Providers;

use App\Services\Installation;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $file = storage_path('app/private/instance.json');
        if (! $this->app->environment('testing') && is_file($file)) {
            $instance = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
            config([
                'app.key' => $instance['key'],
                'app.url' => $instance['url'],
                'avenzia.name' => $instance['name'],
                'avenzia.registration' => $instance['registration'],
                'avenzia.installed' => true,
                'database.default' => 'mysql',
                'database.connections.mysql' => Installation::connection($instance['database']),
                'session.driver' => 'database',
                'cache.default' => 'database',
                'sanctum.stateful' => [parse_url($instance['url'], PHP_URL_HOST).(parse_url($instance['url'], PHP_URL_PORT) ? ':'.parse_url($instance['url'], PHP_URL_PORT) : '')],
                'session.secure' => str_starts_with($instance['url'], 'https://'),
            ]);
        } elseif (! $this->app->environment('testing')) {
            config(['session.driver' => 'file', 'cache.default' => 'file']);
        }

        config(['hashing.driver' => 'argon2id', 'sanctum.expiration' => 60 * 24 * 30]);
    }

    public function boot(): void
    {
        if (config('avenzia.installed')) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme(parse_url(config('app.url'), PHP_URL_SCHEME));
        }
    }
}
