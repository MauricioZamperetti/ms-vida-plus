<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ApiAuthMiddleware;
use App\Http\Middleware\RoleAdminMiddleware;
use App\Http\Middleware\CheckRoleProfissional;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'api_auth' => ApiAuthMiddleware::class,
            'role_admin' => RoleAdminMiddleware::class,
            'role_profissional' => CheckRoleProfissional::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Retornar erros em JSON para requisições API
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*') || $request->is('v1/*') || $request->expectsJson()) {
                $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
                
                $response = [
                    'success' => false,
                    'message' => $e->getMessage() ?: 'Erro interno do servidor',
                ];

                // Em modo debug, incluir detalhes do erro
                if (config('app.debug')) {
                    $response['debug'] = [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => collect($e->getTrace())->take(5)->toArray(),
                    ];
                }

                return response()->json($response, $status);
            }
        });
    })->create();
