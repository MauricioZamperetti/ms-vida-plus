<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se o usuário está autenticado via Sanctum
        if (!auth('sanctum')->check()) {
            return response()->json([
                'message' => 'Não autenticado. Envie um token válido.',
            ], 401);
        }

        // Definir o usuário autenticado para o guard padrão
        auth()->setUser(auth('sanctum')->user());

        return $next($request);
    }
}
