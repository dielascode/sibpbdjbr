<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
        'role' => \App\Http\Middleware\CheckRole::class,
        'incident.approved' => \App\Http\Middleware\EnsureIncidentApproved::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $exception, Request $request) {
            $isPostRequest = $request->server('REQUEST_METHOD', $request->method()) === 'POST';

            if ($request->is('superadmin/destana') && $isPostRequest) {
                return redirect()->route('destana.create', [
                    'upload_error' => 'file_too_large',
                ]);
            }

            if ($request->is('superadmin/destana/*') && $isPostRequest) {
                preg_match('/^superadmin\/destana\/(\d+)$/', $request->path(), $matches);

                if (isset($matches[1])) {
                    return redirect()->route('destana.edit', [
                        'destana' => $matches[1],
                        'upload_error' => 'file_too_large',
                    ]);
                }
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
