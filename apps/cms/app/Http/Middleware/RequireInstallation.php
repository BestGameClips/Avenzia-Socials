<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireInstallation
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('avenzia.installed') || app()->environment('testing') ||
            $request->is('install', 'install/*', 'up')) {
            return $next($request);
        }

        if ($request->is('api/*', '.well-known/*')) {
            return response()->json(['message' => 'Terminez l’installation du CMS.'], 503);
        }

        return redirect('/install');
    }
}
