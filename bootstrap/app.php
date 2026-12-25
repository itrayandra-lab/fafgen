<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'activeMode' => \App\Http\Middleware\ActiveMode::class,
            'feature' => \App\Http\Middleware\FeatureEnabled::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\TrackReferral::class,
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'payment/callback',
            'dropship/payment/callback',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom error page untuk API/admin errors - ONLY for actual 404s
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            // Only for API routes that want JSON
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                    'error' => class_basename($e),
                ], 404);
            }
        });
    })->create();
