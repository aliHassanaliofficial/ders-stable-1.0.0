<?php

use App\Http\Middleware\ConfirmDoctorPassword;
use App\Http\Middleware\EnsureUserExists;
use App\Http\Middleware\SecurityHeaders;
use App\Services\LoggerService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        App\Providers\AppServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'confirm.password' => ConfirmDoctorPassword::class,
        ]);
        $middleware->appendToGroup('auth', EnsureUserExists::class);
        $middleware->appendToGroup('web', SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $logger = app(LoggerService::class);

        // ── Prevent debug output ──────────────────────────────────────────
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->expectsJson() || $request->is('api/*');
        });

        // ── 404: Not Found ────────────────────────────────────────────────
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            $logger->warning('404 Not Found', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }
            return response()->view('errors.404', [], 404);
        });

        // ── 403: Forbidden ────────────────────────────────────────────────
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            $logger->warning('403 Forbidden', [
                'url' => $request->fullUrl(),
                'user_id' => $request->user()?->id,
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You are not authorized to perform this action.'], 403);
            }
            return response()->view('errors.403', ['message' => $e->getMessage()], 403);
        });

        // ── 419: Session Expired ──────────────────────────────────────────
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            $logger->notice('419 Session Expired', [
                'url' => $request->fullUrl(),
                'user_id' => $request->user()?->id,
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired. Please refresh the page.'], 419);
            }
            return response()->view('errors.419', [], 419);
        });

        // ── 401: Unauthenticated ──────────────────────────────────────────
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Please sign in to continue.'], 401);
            }
            return redirect()->guest(route('login'));
        });

        // ── Validation Errors ─────────────────────────────────────────────
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => $e->errors(),
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        });

        // ── 500 / Uncaught exceptions ─────────────────────────────────────
        $exceptions->render(function (HttpException $e, Request $request) {
            $logger->critical('HTTP Exception', [
                'status_code' => $e->getStatusCode(),
                'url' => $request->fullUrl(),
                'user_id' => $request->user()?->id,
                'trace' => $e->getTraceAsString(),
                'payload' => $request->except(['password', 'password_confirmation']),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'An unexpected error occurred.'], 500);
            }
            $status = $e->getStatusCode();
            if (view()->exists("errors.{$status}")) {
                return response()->view("errors.{$status}", [], $status);
            }
            return response()->view('errors.500', [], 500);
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            $logger->critical('Uncaught Exception', [
                'class' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => $request->fullUrl(),
                'user_id' => $request->user()?->id,
                'trace' => $e->getTraceAsString(),
                'payload' => $request->except(['password', 'password_confirmation']),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'An unexpected error occurred.'], 500);
            }
            return response()->view('errors.500', [], 500);
        });

        // ── Report to logger ──────────────────────────────────────────────
        $exceptions->report(function (\Throwable $e) {
            // Prevent duplicate reporting for validation and auth exceptions
            if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
                return false;
            }
        });
    })
    ->create();

$app->useStoragePath(env('APP_STORAGE_PATH', base_path('storage')));

return $app;
