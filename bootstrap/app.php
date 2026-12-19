<?php

use App\Http\Middleware\EnforceMaxSessionLifetime;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Services\ErrorNotificationService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $proxies = env('TRUSTED_PROXIES');
        if ($proxies) {
            $middleware->trustProxies(at: $proxies);
        }

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'session.lifetime' => EnforceMaxSessionLifetime::class,
        ]);

        $middleware->appendToGroup('web', EnforceMaxSessionLifetime::class);
        $middleware->appendToGroup('web', SecurityHeadersMiddleware::class);

        $middleware->redirectUsersTo(
            fn (Request $request): string => route($request->user()?->role?->dashboardRoute() ?? 'admin.dashboard'),
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->stopIgnoring(HttpException::class);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $renderPageExpired = function (Request $request): ?Response {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            if (Auth::check()) {
                Auth::logout();
            }

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return response()->view('errors.419', [
                'redirectUrl' => route('index'),
            ], 419);
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($renderPageExpired): ?Response {
            return $renderPageExpired($request);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($renderPageExpired): ?Response {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            return $renderPageExpired($request);
        });

        $exceptions->report(function (Throwable $e): void {
            app(ErrorNotificationService::class)->handle($e);
        });
    })->create();
