<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/web/village-root.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Only the local nginx proxy is trusted; prevents X-Forwarded-For
        // spoofing and login-throttle bypass.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        // Every uploaded image is resized to the width actually rendered by
        // the templates and converted to WebP before it is stored.
        $middleware->append(\App\Http\Middleware\WrapUploadedFiles::class);

        // Auto-logout authenticated users after 5 minutes of inactivity.
        $middleware->web(append: [
            \App\Http\Middleware\AutoLogoutInactive::class,
            \App\Http\Middleware\CanonicalizeVillageSlug::class,
        ]);

        $middleware->alias([
            'admin-section'  => \App\Http\Middleware\IdentifyAdminSubdomain::class,
            'section'        => \App\Http\Middleware\IdentifySection::class,
            'village'        => \App\Http\Middleware\IdentifyVillage::class,
            'village-access' => \App\Http\Middleware\CheckVillageAccess::class,
            'fee-officer'    => \App\Http\Middleware\FeeOfficerScope::class,
            'expert.access'  => \App\Http\Middleware\EnsureExpertAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
