<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedOnDomainException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            // tenancy
            $centerDomains = config('tenancy.central_domains');
            foreach ($centerDomains as $centerDomain) {
                Route::middleware('web')
                    ->domain($centerDomain)
                    ->group(base_path('routes/web.php'));
            }

            Route::middleware('web')->group(base_path('routes/tenant.php'));
        },
        web: __DIR__.'/../routes/web.php',
        //api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware) {
        // tenancy
        $middleware->group('universal', []);


        $middleware->encryptCookies(except: ['appearance']);

//        $middleware->replace(
//            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
//            \App\Http\Middleware\VerifyCsrfToken::class
//        );
        $middleware->validateCsrfTokens(except: [
//            "*"
            '/payment/sslcommerz/*',
            '/payment/paytm/*',
            '/payment/cashfree/*',
            '/payment/phonepe/*',
            '/api/*',
            '/graphql',
            '/publish-event'
        ]);
        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            VerifyCsrfToken::class,
        ]);
//        $middleware->api(append: [
//        ]);


        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
//            'auth'               => \App\Http\Middleware\Authenticate::class,
            'auth.basic'         => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'auth.session'       => \Illuminate\Session\Middleware\AuthenticateSession::class,
            'cache.headers'      => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can'                => \Illuminate\Auth\Middleware\Authorize::class,
//            'guest'              => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm'   => \Illuminate\Auth\Middleware\RequirePassword::class,
//            'signed'             => \App\Http\Middleware\ValidateSignature::class,
            'throttle'           => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified'           => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'localization'       => \App\Http\Middleware\Localization::class,
            '2fa' =>             \PragmaRX\Google2FALaravel\Middleware::class,
            '2fa.verify' =>     \App\Http\Middleware\VerifyTwoFactorCode::class,
            'otp' =>            \App\Http\Middleware\VerifyOTPEmail::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
        $exceptions->render(function (TenantCouldNotBeIdentifiedException $e) {
            return response()->view('errors.404', [], Response::HTTP_NOT_FOUND);
        });

        $exceptions->render(function (TenantCouldNotBeIdentifiedOnDomainException $e) {
            return response()->view('errors.404', [], Response::HTTP_NOT_FOUND);
        });
    })->create();
