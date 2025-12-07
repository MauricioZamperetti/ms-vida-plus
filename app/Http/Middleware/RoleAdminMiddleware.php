<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('sanctum')->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (!auth('sanctum')->user()->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden - Admin role required'], 403);
        }

        return $next($request);
    }
}
