<?php

use App\Http\Middleware\AdminConsoleAccessCheck;
use App\Http\Middleware\LogActivity;
use App\Http\Middleware\RolePermissionCheck;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin_console_access' => AdminConsoleAccessCheck::class,
            'role_permission_check' => RolePermissionCheck::class,
        ]);

        $middleware->web(append: [
            LogActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
