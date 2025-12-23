<?php


use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TypeRestaurantController;
use App\Http\Controllers\Auth\AuthCustomerController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RefreshTokenController;
use App\Http\Controllers\BackupDatabaseController;
use App\Http\Controllers\Central\AppVersionController;
use App\Http\Controllers\Central\CentralNotificationController;
use App\Http\Controllers\Central\CentralProfileController;
use App\Http\Controllers\Central\CentralUserController;
use App\Http\Controllers\Central\DispatchEmailController;
use App\Http\Controllers\Central\PaymentMethodController;
use App\Http\Controllers\Central\SubscriptionController;
use App\Http\Controllers\Central\TemplateEmailActionsController;
use App\Http\Controllers\Central\TemplateEmailController;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\TerminalController;
use App\Http\Controllers\Frontend\LanguageController as FrontendLanguageController;
use App\Http\Controllers\Frontend\SettingController;
use App\Http\Controllers\Frontend\TokenStoreController;
use App\Http\Controllers\QueryAppController;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\Universal\CompanyController;
use App\Http\Controllers\Universal\ServicesController;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\Localization;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::match(['get', 'post'], '/refresh-token', [RefreshTokenController::class, 'refreshToken']);
// Route::get("/csrf", function (){
//    return csrf_token();
// });
Route::get("/csrf", function (){
    return csrf_token();
});

Route::prefix('v1/')->name('v1.')->group(function () {
//    Route::get('/dining_table_free', [ReserveController::class, 'diningTableFree']);
//    Route::get("/menus", [QueryAppController::class, 'getMenus']);
//    Route::get("/restaurants", [QueryAppController::class, 'getRestaurants']);
    Route::get("menus/offer", [QueryAppController::class, 'getOfferMenus']);
//    Route::get("/restaurant", [QueryAppController::class, 'getRestaurant']);
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::post('/', [CustomerController::class, 'storeV1']);
    });
    Route::get('opening_hours/tenant/{tenant}/branch/{branch}', [QueryAppController::class, 'getOpeningHour']);
    Route::post("reserve/available_zones", [QueryAppController::class, "reserveAvailableZones"]);
    Route::delete("reserve/delete/{id}", [QueryAppController::class, "deleteReserve"]);
    Route::post("auth/customer/register", [AuthCustomerController::class, 'register'])->middleware([ApiKeyMiddleware::class]);
});

Route::prefix('auth')->middleware([ApiKeyMiddleware::class, Localization::class])->name('auth.')->namespace('Auth')->group(function () {
    Route::post('/login', [\App\Http\Controllers\Central\CentralLoginController::class, 'login'])->name('login.');

    Route::prefix('forgot-password')->name('forgot-password.')->group(function () {
        Route::post('/', [ForgotPasswordController::class, 'forgotPassword']);
        Route::post('/verify-code', [ForgotPasswordController::class, 'verifyCode']);
        Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout']);
    });
});

Route::prefix('dashboard')->name('dashboard.')->middleware([ApiKeyMiddleware::class, 'auth:sanctum', Localization::class])->group(function () {
    Route::post('/terminal/php', [TerminalController::class, 'executeArtisan']);
    Route::get("/domains", function (){
        return response()->json([
            'data' => [
                ['domain' => '127.0.0.1'],
                ['domain' => 'localhost'],
                ['domain' => 'bestmenu.site'],
//                ['domain' => 'quick-kingfish-desired.ngrok-free.app'],
//                ['domain' => 'centrally-dear-raccoon.ngrok-free.app'],
//                ['domain' => 'compitweb.online']
            ]
        ]);
    });
    Route::put('/company/super/{company}', [CompanyController::class, 'updateSuper']); // tiene el permiso de actualizar cualquier compañía
    Route::get('/company/super', [CompanyController::class, 'index']);
    Route::delete('/company/super/{company}', [CompanyController::class, 'destroy']);

    Route::resource('/tenant', TenantController::class);
    Route::prefix("send/email")->name("send.email")->group(function () {
        Route::post("/otp-email", [DispatchEmailController::class, 'sendOTP']);
        Route::post("/otp-email-check", function (){
            return "validado";
        })->middleware("otp")->name("otp-email-check");
    });
    Route::post('/tenant/update_migrate', [TenantController::class, 'updateMigrate']);
    Route::post("/tenant/access/{tenant}", [TenantController::class, 'access']);
    Route::post("/tenant/change_subdomain/{tenant}", [TenantController::class, 'changeDomain'])->middleware('2fa.verify');
    Route::post("/tenant/send_credentials/{tenant}", [TenantController::class, 'sendCredentials']);
    Route::post("/tenant/maintenance_mode/{tenant}/{mode}", [TenantController::class, 'maintenanceMode']);
    Route::post("/tenant/maintenance_mode/{mode}", [TenantController::class, 'maintenanceModeAll']);
    Route::post("/tenant/change_status/{tenant}/{status}", [TenantController::class, 'changeStatus']);
    Route::post("/tenant/contacts/{tenant}", [TenantController::class, 'contacts']);

    Route::post('/backup/create', [BackupDatabaseController::class, 'backup']);
    Route::post('/backup/restore', [BackupDatabaseController::class, 'restore']);
    Route::post('/backup/close', [BackupDatabaseController::class, 'close']);
    Route::post('/backup/download', [BackupDatabaseController::class, 'download']);
    Route::post('/backup/delete', [BackupDatabaseController::class, 'destroy']);
    Route::post('/backup/list', [BackupDatabaseController::class, 'index']);

    Route::prefix('mobile-versions')->group(function (){
        Route::get('/', [AppVersionController::class, 'index']);
        Route::post('/', [AppVersionController::class, 'store']);
        Route::get('/show/{app_version}', [AppVersionController::class, 'show']);
        Route::match(['put', 'patch'], '/{app_version}', [AppVersionController::class, 'update']);
        Route::delete('/{app_version}', [AppVersionController::class, 'destroy']);
        Route::get('/download/{app_version}', [AppVersionController::class, 'download']);

    });
    Route::post("/app/new_app", [AppVersionController::class, 'storeApp']);
    Route::get("/app/get_list", [AppVersionController::class, 'getAppList']);


    // Route::post('/tenant', [TenantController::class, 'store']);
    Route::resource('template_emails', TemplateEmailController::class);
    Route::resource('template_email_action', TemplateEmailActionsController::class);

    Route::prefix("/send/email")->name("send.")->group(function (){
        Route::get("/simple-email", [SendEmailController::class, "simpleEmail"]);
        Route::get("/test-email", [SendEmailController::class, "testRecoveryPassword"]);
    });


    Route::prefix('central-profile')->name('central-profile.')->group(function(){
        Route::get('/get',[CentralProfileController::class,'getData']);
        Route::put('/update',[CentralProfileController::class,'update']);
        Route::middleware(['2fa.verify', 'otp'])->group(function (){
            Route::put('/password/update',[CentralProfileController::class,'updatePassword']);
        });
        Route::get("/security/2fa/get_qr", [CentralProfileController::class,'get_qr']);
        Route::get("/security/2fa/disable", [CentralProfileController::class,'disable_2fa']);
        Route::post('/security/2fa/test_code', [CentralProfileController::class,'test_code']);
    });

    Route::prefix('central-users')->name('central-users.')->group(function () {
        Route::get('/', [CentralUserController::class, 'index']);
        Route::post('/', [CentralUserController::class, 'store'])->middleware("2fa.verify");
        Route::post('/send-email-check-account', [CentralUserController::class, 'sendEmailCheckAccount']);
        Route::match(['put', 'patch'], '/update/{user}', [CentralUserController::class, 'update'])->middleware("2fa.verify");
        Route::middleware(['2fa.verify', 'otp'])->group(function (){
            Route::post('/delete/{user}', [CentralUserController::class, 'destroy']);
        });
        // Route::get('/show/{user}', 'show');
    });

    Route::prefix("services")->group(function (){
        Route::get("/", [ServicesController::class, 'index']);
        Route::post("/", [ServicesController::class, 'store']);
        Route::post("/calcule_amount", [ServicesController::class, 'calculeAmount']);
        Route::post('/{service}/plans', [ServicesController::class, 'getPlans']);
        Route::get("/show/{sid}", [ServicesController::class, 'show']);
        Route::match(['put', 'patch'], "/{service}", [ServicesController::class, 'update']);
        Route::delete("/delete/{service}", [ServicesController::class, 'destroy']);
        Route::delete("/delete/force/{service}", [ServicesController::class, 'destroyForceDelete']);
        Route::post("/recover/{service}", [ServicesController::class, 'recover']);
    });
    Route::prefix("method_payments")->group(function (){
        Route::get("/", [PaymentMethodController::class, 'index']);
        Route::post("/", [PaymentMethodController::class, 'store']);
        Route::match(['put', 'patch'], "/{payment_method}", [PaymentMethodController::class, 'update']);
        Route::delete("/{payment_method}", [PaymentMethodController::class, 'destroy']);
    });

    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::post('/check', [SubscriptionController::class, 'checkSubscription'])->name('check');
    });

    // Route::resource('central_notification',CentralNotificationController::class);
    Route::prefix('central_notification')->name('central_notification.')->group(function(){
        Route::get('/', [CentralNotificationController::class, 'index']);
        // Route::post('/{tenant}', [CentralNotificationController::class, 'store']);
        Route::post('/storeMultiple', [CentralNotificationController::class, 'store']);
        Route::post('/fiscalForm', [CentralNotificationController::class, 'newLegalInformation']);
        //Envia una notificacion a todos los tenants
        // Route::post('/{tenant}', [CentralNotificationController::class, 'storeGlobal']);
        Route::match(['put', 'patch'], '/{tenant}/{notification_id}', [CentralNotificationController::class, 'update']);
        Route::delete('/{tenant}/{notification_id}', [CentralNotificationController::class, 'destroy']);
    });

});

Route::prefix('frontend')->name('frontend.')->middleware([ApiKeyMiddleware::class,'auth:sanctum', Localization::class])->group(function () {
    Route::prefix('setting')->name('setting.')->group(function () {
        Route::get('/', [SettingController::class, 'super_index']);


        #Aqui estan las rutas para la nueva configuracion del tenant, falta mover la interfaz
        Route::prefix('currency')->name('currency.')->group(function () {

            Route::get('/', [CurrencyController::class, 'index']);
            Route::get('/show/{currency}', [CurrencyController::class, 'show']);
            Route::post('/', [CurrencyController::class, 'store']);
            Route::match(['put', 'patch'], '/{currency}', [CurrencyController::class, 'update']);
            Route::delete('/{currency}', [CurrencyController::class, 'destroy']);
        });



        Route::prefix('type-restaurant')->name('type-restaurant.')->group(function () {
            Route::get('/', [TypeRestaurantController::class, 'index']);
            Route::get('/show/{typeRestaurant}', [TypeRestaurantController::class, 'show']);
            Route::post('/', [TypeRestaurantController::class, 'store']);
            Route::post( '/{typeRestaurant}', [TypeRestaurantController::class, 'update']);
            Route::delete('/{typeRestaurant}', [TypeRestaurantController::class, 'destroy']);
        });


        Route::prefix('tax')->name('tax.')->group(function () {
            Route::get('/', [TaxController::class, 'index']);
            Route::get('/show/{tax}', [TaxController::class, 'show']);
            Route::post('/', [TaxController::class, 'store']);
            Route::match(['put', 'patch'], '/{tax}', [TaxController::class, 'update']);
            Route::delete('/{tax}', [TaxController::class, 'destroy']);
        });




        //Aqui agregare una ruta la cual reciba la imagen por defecto para los items del menu y las cartas
        //la ruta solo podra recibir el archivo de imagen y podra tanto guardarla como actualizarla.
        Route::prefix('theme')->name('theme.')->group(function () {
            Route::get('/logo', [ThemeController::class, 'getLogo']);
            Route::post('/logo', [ThemeController::class, 'setLogo']);
            Route::delete('/logo', [ThemeController::class, 'deleteLogo']);


            Route::post('/favicon', [ThemeController::class, 'setFaviconLogo']);
            //Tome la decision de separar la logica de estos 2 en caso de que en el futuro se quiera agregar logica o informacion a cada tipo de meta tag
            Route::post('/basic-meta-tags', [ThemeController::class, 'setBasicMetaTags']);

            Route::get('/custom-meta-tags', [ThemeController::class, 'getCustomMetaTags']);
            Route::post('/custom-meta-tags', [ThemeController::class, 'setCustomMetaTags']);
            Route::delete('/custom-meta-tags', [ThemeController::class, 'deleteCustomMetaTag']);

            Route::get('/headers', [ThemeController::class, 'getHeaders']);
            // Route::post('/headers', [ThemeController::class, 'setHeaders']);

        });

    });

    Route::prefix('language')->name('language.')->group(function () {
        Route::get('/', [FrontendLanguageController::class, 'index']);
        Route::get('/show/{language}', [FrontendLanguageController::class, 'show']);
    });

    Route::prefix('device-token')->name('device-token.')->middleware(['auth:sanctum'])->group(function () {
        Route::post('/web', [TokenStoreController::class, 'webToken']);
        Route::post('/mobile', [TokenStoreController::class, 'deviceToken']);
    });


});

require __DIR__.'/api_universal.php';

