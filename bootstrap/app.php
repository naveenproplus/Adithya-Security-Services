<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TrustProxies;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Foundation\Application;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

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
        
        // Trust proxies (Cloudflare, load balancers)
        $middleware->trustProxies(at: '*');
        
        // API routes are stateless (Sanctum token auth) — no CSRF needed for them.
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
