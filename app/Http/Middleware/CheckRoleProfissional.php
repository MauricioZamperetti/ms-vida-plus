<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleProfissional
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Não autenticado'
            ], 401);
        }

        if (!auth()->user()->hasRole(['admin', 'profissional'])) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado. Apenas profissionais e administradores.'
            ], 403);
        }

        return $next($request);
    }
}
