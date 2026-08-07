<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TrustProxies;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin'            => AdminMiddleware::class,
            'user'             => UserMiddleware::class,
            'agent.active'     => \App\Http\Middleware\EnsureAgentIsActive::class,
            'role'             => RoleMiddleware::class,
            'permission'       => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // Avoid Route [login] not defined when guests hit protected routes.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // Trust proxies (Cloudflare, load balancers)
        $middleware->trustProxies(at: '*');

        // API routes are stateless (Sanctum token auth) — no CSRF needed for them.
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Always return JSON for Agent API (even without Accept: application/json).
        $exceptions->shouldRenderJsonWhen(function (Request $request, \Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], 401);
            }
        });

        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                $model = class_basename($e->getModel());
                $message = match ($model) {
                    'SecurityEmployee' => 'Employee not found.',
                    'SupportTicket'    => 'Ticket not found.',
                    default            => 'Resource not found.',
                };

                return response()->json(['success' => false, 'message' => $message], 404);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                $previous = $e->getPrevious();
                if ($previous instanceof ModelNotFoundException) {
                    $model = class_basename($previous->getModel());
                    $message = match ($model) {
                        'SecurityEmployee' => 'Employee not found.',
                        'SupportTicket'    => 'Ticket not found.',
                        default            => 'Resource not found.',
                    };

                    return response()->json(['success' => false, 'message' => $message], 404);
                }

                return response()->json(['success' => false, 'message' => 'Endpoint not found.'], 404);
            }
        });
    })->create();
