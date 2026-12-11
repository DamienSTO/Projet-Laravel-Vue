<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('x-api-key');

        if (! $key) {
            abort(401, 'Clé API manquante');
        }

        $apiKey = ApiKey::with('user')->where('key', $key)->first();

        if (! $apiKey) {
            abort(401, 'Clé API invalide');
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}