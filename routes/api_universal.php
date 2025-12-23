<?php

use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Auth\AuthCustomerController;
use App\Http\Controllers\Central\SubscriptionController;
use App\Http\Controllers\Universal\CityController;
use App\Http\Controllers\Universal\CompanyController;
use App\Http\Controllers\Universal\CountryController;
use App\Http\Controllers\Universal\EnumListController;
use App\Http\Controllers\Universal\PageController;
use App\Http\Controllers\Universal\SocialMediaController;
use App\Http\Controllers\Universal\StateController;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\Localization;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Universal\ServicesController;

Route::prefix('frontend')->group(function (){
    Route::prefix('theme')->name('theme.')->group(function () {
        Route::get('/', [ThemeController::class, 'index']);
        Route::get('/headers', [ThemeController::class, 'getHeaders']);

        Route::get('/logo', [ThemeController::class, 'getLogo']);
        Route::get('/custom-meta-tags', [ThemeController::class, 'getCustomMetaTags']);
    });
    Route::prefix('page')->name('page.')->group(function () {
        Route::get('/', [PageController::class, 'index']);
        Route::get('/show/{page:slug}', [PageController::class, 'show']);
        Route::get('/page-info/{page}', [PageController::class, 'show']);
    });
});

Route::prefix('admin')->name('admin.')->middleware([ApiKeyMiddleware::class, 'auth:sanctum', Localization::class])->group(function () {
    Route::resource('/social_media', SocialMediaController::class);
    Route::post("/social_all", [SocialMediaController::class, 'storeAll']);

    Route::prefix('company')->name('company.')->group(function () {
        Route::get('/super', [CompanyController::class, 'getSuperCompany']);
    });

    Route::prefix('country')->name('country.')->group(function () {
        Route::get('/', [CountryController::class, 'index']);
        Route::get('/iso2', [CountryController::class, 'countriesIso2']);
        Route::get('/show/{country}', [CountryController::class, 'show']);
        Route::get('/countries', [CountryController::class, 'findCountries']);
        Route::get('/location', [CountryController::class, 'findLocation']);
    });

    Route::prefix('state')->name('state.')->group(function () {
        Route::get('/', [StateController::class, 'index']);
        Route::get('/show/{state}', [StateController::class, 'show']);
        Route::get('/{codCountry}', [StateController::class, 'findStates']);
    });

    Route::prefix('city')->name('city.')->group(function () {
        Route::get('/', [CityController::class, 'index']);
        Route::get('/show/{city}', [CityController::class, 'show']);
        Route::get('/{codState}', [CityController::class, 'findCities']);
    });

    Route::get('/enum/{enum}', [EnumListController::class, 'show']);
    Route::get('/enums', [EnumListController::class, 'index']);

});


Route::prefix("dashboard")->group(function (){
    Route::resource('/page', PageController::class);

    Route::prefix("services")->group(function (){
        Route::get("/", [ServicesController::class, 'index']);
        Route::get("/show/{service}", [ServicesController::class, 'show']);
    });
    Route::prefix("subscriptions")->group(function (){
        Route::get('/', [SubscriptionController::class, 'getCompaniesWithSubscriptions']);
        Route::get('/without', [SubscriptionController::class, 'getCompaniesWithoutSubscriptions']);
        Route::post("/create", [SubscriptionController::class, 'createSubscription']);
        Route::post("/demo", [SubscriptionController::class, 'createDemoSubscription']);
        Route::post("/trial", [SubscriptionController::class, 'createTrialSubscription']);
        Route::post("/suspend", [SubscriptionController::class, 'suspendSubscription']);
        Route::post("/reactivate", [SubscriptionController::class, 'reactivateSubscription']);
        Route::get("/company/{company_id}", [SubscriptionController::class, 'getSubscriptionsByCompany']);
    });
});
