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
            return response()->json(['message' => 'Clé API manquante.'], 401);
        }

        $apiKey = ApiKey::with('user')->where('key', hash('sha256', $key))->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide.'], 401);
        }

        // Permet d'utiliser $request->user() dans la route
        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
