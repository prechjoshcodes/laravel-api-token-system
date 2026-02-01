<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'authenticate_session' => \App\Http\Middleware\AuthenticateSession::class,
            'authorize_admin' => \App\Http\Middleware\AuthorizeAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
         $exceptions->render(function (Throwable $e, Request $request) {
            $statusCode = $e instanceof HttpExceptionInterface
                ? $e->getStatusCode()
                : 500;

            // Safe error message
            $message = $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException
                ? 'Too many logout requests. Please try again later.'
                : (app()->environment('production')
                    ? 'An unexpected error occurred. Please try again later.'
                    : $e->getMessage());

            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => $statusCode,
                'MESSAGE_CODE' => 'INTERNAL_SERVER_ERROR',
                'MESSAGE' => $message,
                "EXCEPTION"   => app()->environment('production') ? null : class_basename($e),
            ], $statusCode);
        });
    })->create();
