<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\RootController;
use App\Http\Middleware\CheckSubscriptionStatus;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\CheckTenantForMaintenanceMode;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the Tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    CheckTenantForMaintenanceMode::class,
])->group(function () {
//    Route::get('/', function () {
//        return 'This is your multi-Tenant application. The id of the current Tenant is ' . tenant('id');
//    });
    Route::get('/', [RootController::class, 'tenant'])->name('home_tenant')->middleware([CheckSubscriptionStatus::class]);
    Route::get("/access", [LoginController::class, 'access'])->middleware([CheckSubscriptionStatus::class]);
    Route::get('/web', [\App\Http\Controllers\Frontend\RootController::class, 'tenant'])->middleware([CheckSubscriptionStatus::class])->name('home');

    Route::get('/subscription-expiration', [RootController::class, 'subscriptionExpiration'])->name("subscription-expiration");
    Route::prefix('api')->name('api.')->group(function () {
        require __DIR__.'/api_tenant.php';
    });
});
