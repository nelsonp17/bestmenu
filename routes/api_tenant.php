<?php


use App\Http\Controllers\Admin\AdministratorAddressController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\BusinessDayController;
use App\Http\Controllers\Admin\ClosingDaysController;
use App\Http\Controllers\Admin\CompanyTypeRestaurantController;
use App\Http\Controllers\Admin\CountryCodeController;
use App\Http\Controllers\Admin\CreditBalanceReportController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\CustomerAddressController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DefaultAccessController;
use App\Http\Controllers\Admin\DiningTableController;
use App\Http\Controllers\Admin\EmployeeAddressController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ItemAddonController;
use App\Http\Controllers\Admin\ItemAttributeController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ItemExtraController;
use App\Http\Controllers\Admin\ItemVariationController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\LetterSectionController;
use App\Http\Controllers\Admin\MenuEditController;
use App\Http\Controllers\Admin\MenuFoodController;
use App\Http\Controllers\Admin\MenuFoodDessertController;
use App\Http\Controllers\Admin\MenuFoodDrinkController;
use App\Http\Controllers\Admin\MenuFoodMainController;
use App\Http\Controllers\Admin\MenuFoodSaladController;
use App\Http\Controllers\Admin\MenuFoodStarterController;
use App\Http\Controllers\Admin\MethodPaymentCompanyController;
use App\Http\Controllers\Admin\MethodPaymentController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OpeningHourController;
use App\Http\Controllers\Admin\OtpController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\Reports\ReportExcelController;
use App\Http\Controllers\Admin\ReservationHourController;
use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SiteAdminController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\StoolsController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\TenantNotificationController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TimezoneController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\ZoneBarController;
use App\Http\Controllers\Admin\ZoneController;
use App\Http\Controllers\Auth\DeactivateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RefreshTokenController;
use App\Http\Controllers\Frontend\ItemController as FrontendItemController;
use App\Http\Controllers\Frontend\LanguageController as FrontendLanguageController;
use App\Http\Controllers\Frontend\MenuFoodController as FrontendMenuFoodController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\SettingController;
use App\Http\Controllers\Frontend\TokenStoreController;
use App\Http\Controllers\Image\TestManagerStorageController;
use App\Http\Controllers\Table\DiningTableController as TableDiningTableController;
use App\Http\Controllers\Universal\CoreCompanyController;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\CheckSubscriptionStatusApi;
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

// Route::prefix('v1/')->name('v1.')->group(function () {
//     Route::post('/dining_table_free', [ReserveController::class, 'diningTableFree']);
// });

Route::middleware([CheckSubscriptionStatusApi::class])->group(function (){

    Route::prefix('appwrite')->name('appwrite.')->group(function (){
        Route::post('/upload', [TestManagerStorageController::class, 'testUpload']);
        Route::post('/update', [TestManagerStorageController::class, 'testUpdate']);
        Route::delete('/delete', [TestManagerStorageController::class, 'testDelete']);
        Route::get('/download', [TestManagerStorageController::class, 'testDownload']);
        Route::get('/find', [TestManagerStorageController::class, 'testFind']);
        Route::get('/upload_files', [TestManagerStorageController::class, 'uploadFiles']);

        Route::post('/clear_bucket', [TestManagerStorageController::class, 'testClearBucket']);
        Route::post('/qr', [TestManagerStorageController::class, 'testQr']);
    });

    // RUTAS DE EXPORTACIÓN
    Route::prefix('export')->name('export.')->group(function (){
        Route::get('/menu-food', [ReportExcelController::class, 'articles']);
    });

    Route::match(['get', 'post'], '/login', function () {
        return response()->json(['errors' => 'unauthenticated'], 401);
    })->name('login');

    Route::match(['get', 'post'], '/refresh-token', [RefreshTokenController::class, 'refreshToken']);


    Route::prefix('auth')->middleware([ApiKeyMiddleware::class, Localization::class])->name('auth.')->namespace('Auth')->group(function () {
        Route::post('/login', [LoginController::class, 'login']); #/auth/login

//        Route::prefix('forgot-password')->name('forgot-password.')->group(function () {
//            Route::post('/', [ForgotPasswordController::class, 'forgotPassword']);
//            Route::post('/verify-code', [ForgotPasswordController::class, 'verifyCode']);
//            Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);
//        });

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [LoginController::class, 'logout']);
            Route::post('/delete-account', [DeactivateController::class, 'deleteAccount']);
        });
    });

    /* all routes must be singular word*/
    Route::prefix('profile')->name('profile.')->middleware([ApiKeyMiddleware::class, Localization::class, 'auth:sanctum'])->group(function () {
        Route::get('/', [ProfileController::class, 'profile']);
        Route::match(['put', 'patch'], '/', [ProfileController::class, 'update']);
        Route::match(['put', 'patch'], '/change-password', [ProfileController::class, 'changePassword']);
        Route::post('/change-image', [ProfileController::class, 'changeImage']);
    });

    Route::prefix('admin')->name('admin.')->middleware([ApiKeyMiddleware::class, Localization::class, 'auth:sanctum'])->group(function () {
        Route::prefix('default-access')->name('default-access.')->group(function () {
            Route::get('/', [DefaultAccessController::class, 'index']);
            Route::post('/', [DefaultAccessController::class, 'storeOrUpdate']);
        });

        Route::prefix('export')->name('export.')->group(function (){
            Route::prefix('report')->name('report.')->group(function (){
                Route::get('/articles', [ReportExcelController::class, 'articles']);
            });
        });

        Route::prefix('setting')->name('setting.')->group(function () {

            // rutas Central Tenant
            Route::prefix('company')->name('company.')->group(function () {
                Route::get('/', [CoreCompanyController::class, 'index']);
                Route::post('/', [CoreCompanyController::class, 'store']);
                Route::get('/show/{company}', [CoreCompanyController::class, 'show']);
                Route::match(['put', 'patch'], '/{company}', [CoreCompanyController::class, 'update']);
                Route::delete( '/{company}', [CoreCompanyController::class, 'destroy']);

                //Endpoints para datos fiscales
    //            Route::prefix('fiscal')->name('fiscal.')->group(function () {
    //                Route::get('/', [FiscalCompanyController::class, 'index']);
    //                Route::match(['put', 'patch'], '/', [FiscalCompanyController::class, 'update']);
    //            });
            });

            Route::prefix('site')->name('site.')->group(function () {
                Route::get('/', [SiteController::class, 'index']);
                Route::match(['put', 'patch'], '/', [SiteController::class, 'update']);
    //            Route::get('/{branch}', [SiteAdminController::class, 'index']);
    //            Route::match(['put', 'patch'], '/{branch}', [SiteAdminController::class, 'update']);
            });

            Route::prefix('currency')->name('currency.')->group(function () {
                Route::get('/', [CurrencyController::class, 'index']);
                Route::get('/show/{currency}', [CurrencyController::class, 'show']);
            //     Route::post('/', [CurrencyController::class, 'store']);
            //     Route::match(['put', 'patch'], '/{currency}', [CurrencyController::class, 'update']);
            //     Route::delete('/{currency}', [CurrencyController::class, 'destroy']);
            });

            Route::prefix('tax')->name('tax.')->group(function () {
                Route::get('/', [TaxController::class, 'index']);
                Route::get('/show/{tax}', [TaxController::class, 'show']);
                // Route::post('/', [TaxController::class, 'store']);
                // Route::match(['put', 'patch'], '/{tax}', [TaxController::class, 'update']);
                // Route::delete('/{tax}', [TaxController::class, 'destroy']);
            });

            // Route::prefix('type-restaurant')->name('type-restaurant.')->group(function () {
            //     Route::get('/', [TypeRestaurantController::class, 'index']);
            //     Route::get('/show/{typeRestaurant}', [TypeRestaurantController::class, 'show']);
            //     Route::post('/', [TypeRestaurantController::class, 'store']);
            //     Route::match(['put', 'patch'], '/{typeRestaurant}', [TypeRestaurantController::class, 'update']);
            //     Route::delete('/{typeRestaurant}', [TypeRestaurantController::class, 'destroy']);
            // });

            Route::prefix('item-attribute')->name('item-attribute.')->group(function () {
                Route::get('/{branch}', [ItemAttributeController::class, 'index']);
                Route::get('/show/{itemAttribute}', [ItemAttributeController::class, 'show']);
                Route::post('/{branch}', [ItemAttributeController::class, 'store']);
                Route::match(['put', 'patch'], '/{itemAttribute}', [ItemAttributeController::class, 'update']);
                Route::delete('/{itemAttribute}', [ItemAttributeController::class, 'destroy']);
            });

    //        Route::prefix('menu-section')->name('menu-section.')->group(function () {
    //            Route::get('/', [MenuSectionController::class, 'index']);
    //        });
    //
    //        Route::prefix('menu-template')->name('menu-template.')->group(function () {
    //            Route::get('/', [MenuTemplateController::class, 'index']);
    //            Route::get('/show/{menuTemplate}', [MenuTemplateController::class, 'show']);
    //            Route::post('/', [MenuTemplateController::class, 'store']);
    //            Route::match(['put', 'patch'], '/{menuTemplate}', [MenuTemplateController::class, 'update']);
    //            Route::delete('/{menuTemplate}', [MenuTemplateController::class, 'destroy']);
    //        });

            Route::prefix('theme')->name('theme.')->group(function () {
                Route::get('/', [ThemeController::class, 'index']);
                Route::post('/', [ThemeController::class, 'update']);
            });

            Route::prefix('otp')->name('otp.')->group(function () {
                Route::get('/', [OtpController::class, 'index']);
                Route::match(['put', 'patch'], '/', [OtpController::class, 'update']);
            });

            Route::prefix('role')->name('role.')->group(function () {
                Route::get('/', [RoleController::class, 'index']);
                Route::post('/', [RoleController::class, 'store']);
                Route::get('/show/{role}', [RoleController::class, 'show']);
                Route::match(['put', 'patch'], '/{role}', [RoleController::class, 'update']);
                Route::delete('/{role}', [RoleController::class, 'destroy']);
            });

            Route::prefix('permission')->name('permission.')->group(function () {
                Route::get('/{role}', [PermissionController::class, 'index']);
                Route::match(['put', 'patch'], '/{role}', [PermissionController::class, 'update']);
            });


            Route::prefix('language')->name('language.')->group(function () {
                Route::get('/', [LanguageController::class, 'index']);
                Route::post('/', [LanguageController::class, 'store']);
                Route::get('/show/{language}', [LanguageController::class, 'show']);
                Route::match(['post', 'put', 'patch'], '/update/{language}', [LanguageController::class, 'update']);
                Route::delete('/{language}', [LanguageController::class, 'destroy']);

                Route::get('/file-list/{language:code}', [LanguageController::class, 'fileList']);
                Route::post('/file-text', [LanguageController::class, 'fileText']);
                Route::post('/file-text/store', [LanguageController::class, 'fileTextStore']);
            });

            Route::prefix('notification')->name('notification.')->group(function () {
                Route::get('/', [NotificationController::class, 'index']);
                Route::match(['put', 'patch'], '/', [NotificationController::class, 'update']);
            });
        });

        Route::prefix('administrations')->name('administrations.')->group(function () {
            Route::prefix('menu-edit')->name('menu-edit.')->group(function () {
                Route::get('/', [MenuEditController::class, 'getAll']);
                Route::post('/', [MenuEditController::class, 'change']);
            });

            Route::prefix('site-admin')->name('site-admin.')->group(function () {
                //Esta es la ruta que falla
                Route::get('/{branch}', [SiteAdminController::class, 'index']);
                Route::match(['put', 'patch'], '/{branch}', [SiteAdminController::class, 'update']);
            });
            Route::prefix('days-off')->name('days-off.')->group(function () {
                Route::post('/{branch}', [ClosingDaysController::class, 'store']);
                Route::get('/{branch}',  [ClosingDaysController::class, 'index']);
                //Route::match(['put', 'patch'], '/{branch}', [ClosingDaysController::class, 'update']);
                Route::delete('/{daysoff}', [ClosingDaysController::class, 'destroy']);
                Route::get('/fechascierre/{branch}',  [ClosingDaysController::class, 'fechascierre']);
                Route::post('/destroy_date/{date}', [ClosingDaysController::class, 'destroy_date']);
            });

            Route::prefix('branch')->name('branch.')->group(function () {
                Route::get('/', [BranchController::class, 'index']);
                Route::get('/show/{branch}', [BranchController::class, 'show']);
                Route::post('/', [BranchController::class, 'store']);
                Route::match(['put', 'patch'], '/{branch}', [BranchController::class, 'update']);
                Route::delete('/{branch}', [BranchController::class, 'destroy']);
            });

            Route::prefix('company')->name('company.')->group(function () {
    //            Route::get('/', [CompanyController::class, 'index']);
    //            Route::get('/show/{company}', [CompanyController::class, 'show']);
    //            Route::post('/', [CompanyController::class, 'store']);
    //            Route::match(['put', 'patch'], '/{company}', [CompanyController::class, 'update']);
    //            Route::delete('/{company}', [CompanyController::class, 'destroy']);
    //            Route::get('/', [CompanyController::class, 'showTenant']);


                // rutas para Tenant
                Route::get('/', [CoreCompanyController::class, 'companyCurrent']);
                Route::match(['put', 'patch'], '/{company}', [CoreCompanyController::class, 'update']);
                Route::get('/save_setting/{company}', [CoreCompanyController::class, 'saveSetting']);

                Route::get('/selected-image', [CoreCompanyController::class, 'getSelectImage']);
            });


            Route::prefix('type-restaurant')->name('type-restaurant.')->group(function () {
                Route::get('/', [CompanyTypeRestaurantController::class, 'typeRestaurantList']);
            });

            Route::prefix('kitchen')->name('kitchen.')->group(function () {
                Route::get('/', [CompanyTypeRestaurantController::class, 'index']);
                Route::get('show/{companyTypeRestaurant}', [CompanyTypeRestaurantController::class, 'show']);
                Route::post('/', [CompanyTypeRestaurantController::class, 'store']);
                Route::match(['put', 'patch'], '/{companyTypeRestaurant}', [CompanyTypeRestaurantController::class, 'update']);
                Route::delete( '/{companyTypeRestaurant}', [CompanyTypeRestaurantController::class, 'destroy']);
            });

            // Mails de factura
    //        Route::prefix('mail')->name('mail.')->group(function () {
    //            Route::get('/', [NotificacionMailController::class, 'index']);
    //            Route::post('/factura/{order}', [NotificacionMailController::class, 'send']);
    //            Route::match(['put', 'patch'], '/', [NotificacionMailController::class, 'update']);
    //        });
        });

        Route::prefix('customer')->name('customer.')->group(function () {
            Route::get('/', [CustomerController::class, 'index']);
            Route::post('/', [CustomerController::class, 'store']);
            Route::get('/show/{customer}', [CustomerController::class, 'show']);
            Route::match(['post', 'put', 'patch'], '/{customer}', [CustomerController::class, 'update']);
            Route::delete('/{customer}', [CustomerController::class, 'destroy']);

            Route::get('/export', [CustomerController::class, 'export']);
          //  Route::post('/change-password/{customer}', [CustomerController::class, 'changePassword']);
          //  Route::post('/change-image/{customer}', [CustomerController::class, 'changeImage']);
         //   Route::get('/my-order/{customer}', [CustomerController::class, 'myOrder']);

            Route::get('/address/{customer}', [CustomerAddressController::class, 'index']);
            Route::get('/address/show/{customer}/{address}', [CustomerAddressController::class, 'show']);
            Route::post('/address/{customer}', [CustomerAddressController::class, 'store']);
            Route::match(['put', 'patch'], '/address/{customer}/{address}', [CustomerAddressController::class, 'update']);
            Route::delete('/address/{customer}/{address}', [CustomerAddressController::class, 'destroy']);
        });

        Route::prefix('employee')->name('employee.')->group(function () {
            Route::get('/', [EmployeeController::class, 'index']);
            Route::post('/', [EmployeeController::class, 'store']);
            Route::get('/show/{employee}', [EmployeeController::class, 'show']);
            Route::match(['put', 'patch'], '/{employee}', [EmployeeController::class, 'update']);
            Route::delete('/{employee}', [EmployeeController::class, 'destroy']);

            // Mover la ruta de exportación antes de la ruta con parámetro {role}
            Route::get('/export', [EmployeeController::class, 'export']);
            Route::get('/{role}', [EmployeeController::class, 'getEmployeesByRole']);

            Route::post('/change-password/{employee}', [EmployeeController::class, 'changePassword']);
            Route::post('/change-image/{employee}', [EmployeeController::class, 'changeImage']);

            Route::get('/my-order/{employee}', [EmployeeController::class, 'myOrder']);

            Route::get('/address/{employee}', [EmployeeAddressController::class, 'index']);
            Route::get('/address/show/{employee}/{address}', [EmployeeAddressController::class, 'show']);
            Route::post('/address/{employee}', [EmployeeAddressController::class, 'store']);
            Route::match(['put', 'patch'], '/address/{employee}/{address}', [EmployeeAddressController::class, 'update']);
            Route::delete('/address/{employee}/{address}', [EmployeeAddressController::class, 'destroy']);
        });


        Route::prefix('offer')->name('offer.')->group(function () {
            Route::get('/', [OfferController::class, 'index']);
            Route::get('/show/{offer}', [OfferController::class, 'show']);
            Route::post('/', [OfferController::class, 'store']);
            Route::match(['post', 'put', 'patch'], '/{offer}', [OfferController::class, 'update']);
            Route::delete('/{offer}', [OfferController::class, 'destroy']);
            Route::get('/export', [OfferController::class, 'export']);
            Route::post('/change-image/{offer}', [OfferController::class, 'changeImage']);

        });

        Route::prefix('item')->name('item.')->group(function () {
            Route::get('/', [ItemController::class, 'index']);
            Route::get('/check_if_item_deleted', [ItemController::class, 'check_if_item_deleted']);
            Route::get('/restore', [ItemController::class, 'restore']);
            Route::get('/show/{item}', [ItemController::class, 'show']);
            Route::post('/', [ItemController::class, 'store']);
            Route::match(['put', 'patch'], '/{item}', [ItemController::class, 'update']);
            Route::delete('/{item}', [ItemController::class, 'destroy']);
            Route::post('/change-image/{item}', [ItemController::class, 'changeImage']);
            Route::get('/export', [ReportExcelController::class, 'itemTable']);

            //Rutas para menu de portada
            Route::match(['post', 'put', 'patch'], '/selected-image/{menuFood}', [ItemController::class, 'selectImage']);

            Route::get('/selected-image', [ItemController::class, 'getSelectImage']);

            Route::get('/variation/{item}', [ItemVariationController::class, 'index']);
            Route::get('/variation/group-by-attribute/{item}', [ItemVariationController::class, 'listGroupByAttribute']);
            Route::post('/variation/{item}', [ItemVariationController::class, 'store']);
            Route::match(['put', 'patch'], '/variation/{item}/{itemVariation}', [ItemVariationController::class, 'update']);
            Route::delete('/variation/{item}/{itemVariation}', [ItemVariationController::class, 'destroy']);
            Route::get('/variation/{item}/show/{itemVariation}', [ItemVariationController::class, 'show']);

            Route::get('/extra/{item}', [ItemExtraController::class, 'index']);
            Route::post('/extra/{item}', [ItemExtraController::class, 'store']);
            Route::match(['put', 'patch'], '/extra/{item}/{itemExtra}', [ItemExtraController::class, 'update']);
            Route::delete('/extra/{item}/{itemExtra}', [ItemExtraController::class, 'destroy']);
            Route::get('/extra/{item}/show/{itemExtra}', [ItemExtraController::class, 'show']);

            Route::get('/addon/{item}', [ItemAddonController::class, 'index']);
            Route::post('/addon/{item}', [ItemAddonController::class, 'store']);
            Route::match(['put', 'patch'], '/addon/{item}/{itemAddon}', [ItemAddonController::class, 'update']);
            Route::delete('/addon/{item}/{itemAddon}', [ItemAddonController::class, 'destroy']);
        });

        Route::prefix('menu-food')->name('menu-food.')->group(function () {
            Route::get('/', [MenuFoodController::class, 'index']);
            Route::get('/show/{menuFood}', [MenuFoodController::class, 'show']);
            Route::get('/check_if_item_deleted', [MenuFoodController::class, 'check_if_item_deleted']);
            Route::get('/restore', [MenuFoodController::class, 'restore']);
            Route::post('/', [MenuFoodController::class, 'store']);
            Route::match(['put', 'patch'], '/{menuFood}', [MenuFoodController::class, 'update']);
            Route::delete('/{menuFood}', [MenuFoodController::class, 'destroy']);
            Route::post('/change-image/{menuFood}', [MenuFoodController::class, 'changeImage']);
            Route::match(['get', 'post'], '/export', [ReportExcelController::class, 'menuTable']);

            // actualizar includes bebidas y entrantes
            Route::post("/drink/include/{menu}", [MenuFoodController::class, 'includeDrink']);
            Route::post("/starter/include/{menu}", [MenuFoodController::class, 'includeStarter']);

            //Rutas para menu de portada
            Route::match(['post', 'put', 'patch'], '/selected-image/{menuFood}', [MenuFoodController::class, 'selectImage']);

            Route::get('/selected-image', [MenuFoodController::class, 'getSelectImage']);

            //-------------SALADS---------------
            Route::get('/salad/{menuFood}', [MenuFoodSaladController::class, 'index']);
            Route::post('/salad/{menuFood}', [MenuFoodSaladController::class, 'store']);
            Route::match(['put', 'patch'], '/salad/{menuFood}/{menuFoodSalad}', [MenuFoodSaladController::class, 'update']);
            Route::delete('/salad/{menuFood}/{menuFoodSalad}', [MenuFoodSaladController::class, 'destroy']);
            Route::get('/salad/{menuFood}/show/{menuFoodSalad}', [MenuFoodSaladController::class, 'show']);

            //-------------STARTERS---------------
            Route::get('/starter/{menuFood}', [MenuFoodStarterController::class, 'index']);
            Route::post('/starter/{menuFood}', [MenuFoodStarterController::class, 'store']);
            Route::match(['put', 'patch'], '/starter/{menuFood}/{menuFoodStarter}', [MenuFoodStarterController::class, 'update']);
            Route::delete('/starter/{menuFood}/{menuFoodStarter}', [MenuFoodStarterController::class, 'destroy']);
            Route::get('/starter/{menuFood}/show/{menuFoodStarter}', [MenuFoodStarterController::class, 'show']);

            //-------------MAINS---------------
            Route::get('/main/{menuFood}', [MenuFoodMainController::class, 'index']);
            Route::post('/main/{menuFood}', [MenuFoodMainController::class, 'store']);
            Route::match(['put', 'patch'], '/main/{menuFood}/{menuFoodMain}', [MenuFoodMainController::class, 'update']);
            Route::delete('/main/{menuFood}/{menuFoodMain}', [MenuFoodMainController::class, 'destroy']);
            Route::get('/main/{menuFood}/show/{menuFoodMain}', [MenuFoodMainController::class, 'show']);

            //-------------DRINKS---------------
            Route::get('/drink/{menuFood}', [MenuFoodDrinkController::class, 'index']);
            Route::post('/drink/{menuFood}', [MenuFoodDrinkController::class, 'store']);
            Route::match(['put', 'patch'], '/drink/{menuFood}/{menuFoodDrink}', [MenuFoodDrinkController::class, 'update']);
            Route::delete('/drink/{menuFood}/{menuFoodDrink}', [MenuFoodDrinkController::class, 'destroy']);
            Route::get('/drink/{menuFood}/show/{menuFoodDrink}', [MenuFoodDrinkController::class, 'show']);

            //-------------DESSERTS---------------
            Route::get('/dessert/{menuFood}', [MenuFoodDessertController::class, 'index']);
            Route::post('/dessert/{menuFood}', [MenuFoodDessertController::class, 'store']);
            Route::match(['put', 'patch'], '/dessert/{menuFood}/{menuFoodDessert}', [MenuFoodDessertController::class, 'update']);
            Route::delete('/dessert/{menuFood}/{menuFoodDessert}', [MenuFoodDessertController::class, 'destroy']);
            Route::get('/dessert/{menuFood}/show/{menuFoodDessert}', [MenuFoodDessertController::class, 'show']);
        });



        Route::prefix('administrator')->name('administrator.')->group(function () {
            Route::get('/address/{administrator}', [AdministratorAddressController::class, 'index']);
            Route::get('/address/show/{administrator}/{address}', [AdministratorAddressController::class, 'show']);
            Route::post('/address/{administrator}', [AdministratorAddressController::class, 'store']);
            Route::match(
                ['put', 'patch'],
                '/address/{administrator}/{address}',
                [AdministratorAddressController::class, 'update']
            );
            Route::delete('/address/{administrator}/{address}', [AdministratorAddressController::class, 'destroy']);

        });

        Route::prefix('timezone')->name('timezone.')->group(function () {
            Route::get('/', [TimezoneController::class, 'index']);
        });

        Route::prefix('dashboard')->name('dashboard.')->group(function () {
            Route::get('/total-sales', [DashboardController::class, 'totalSales']);
            Route::get('/total-orders', [DashboardController::class, 'totalOrders']);
            Route::get('/total-customers', [DashboardController::class, 'totalCustomers']);
            Route::get('/total-menu-items', [DashboardController::class, 'totalMenuItems']);
            Route::get('/total-menu-foods', [DashboardController::class, 'totalMenuFoods']);
            Route::get('/sales-summary', [DashboardController::class, 'salesSummary']);
            Route::get('/customer-states', [DashboardController::class, 'customerStates']);
//            Route::get('/featured-items', [DashboardController::class, 'featuredItems']);
//            Route::get('/featured-menu-foods', [DashboardController::class, 'featuredMenuFoods']);

            Route::get('/popular-items', [DashboardController::class, 'mostPopularItems']);
            Route::get('/popular-menu-foods', [DashboardController::class, 'mostPopularMenuFoods']);
        });

        Route::get('/notification', [TenantNotificationController::class, 'index']);
        Route::delete('/notification/{notification_id?}', [TenantNotificationController::class, 'delete']);
        Route::match(['put','patch'],'/notification/{notification_id}', [TenantNotificationController::class, 'setAsRead']);


        Route::prefix('articles-report')->name('articles-report.')->group(function () {
            Route::prefix('items')->name('items.')->group(function () {
                Route::get('/', [ReportExcelController::class, 'items']);
                Route::get('/name-list', [ItemController::class, 'nameList']);
            });

            Route::prefix('menu')->name('items.')->group(function () {
                Route::get('/', [ReportExcelController::class, 'menu']);
                Route::get('/name-list', [MenuFoodController::class, 'nameList']);
            });
        });


        Route::prefix('credit-balance-report')->name('credit-balance-report.')->group(function () {
            Route::get('/', [CreditBalanceReportController::class, 'index']);
            Route::get('/export', [CreditBalanceReportController::class, 'export']);
        });


        Route::prefix('country-code')->name('country-code.')->group(function () {
            Route::get('/', [CountryCodeController::class, 'index']);
            Route::get('/show/{country}', [CountryCodeController::class, 'show']);
        });

        Route::prefix('transaction')->name('transaction.')->middleware(['auth:sanctum'])->group(function () {
            Route::get('/', [TransactionController::class, 'index']);
            Route::get('/export', [TransactionController::class, 'export']);
        });

        Route::apiResource('reserve', ReserveController::class);
        Route::get("reserves/event_push", [ReserveController::class, 'eventPush']);
        Route::post("reserves/change_state", [ReserveController::class, 'changeState']);
        Route::get('reserves/available-dates/{branch}', [ReserveController::class, 'getAvailableDates']);
        Route::get('reserves/available-slots/{branch}/{date}', [ReserveController::class, 'getAvailableSlotsForDate']);
        Route::post('/dining_table_free', [ReserveController::class, 'diningTableFree']);

        Route::prefix('dining-table')->name('dining-table.')->group(function () {
            Route::get('/', [DiningTableController::class, 'index']);
            Route::get('/show/{diningTable}', [DiningTableController::class, 'show']);
            Route::post('/', [DiningTableController::class, 'store']);
            Route::match(['post', 'put', 'patch'], '/{diningTable}', [DiningTableController::class, 'update']);
            Route::delete('/{diningTable}', [DiningTableController::class, 'destroy']);
            Route::get('/export', [DiningTableController::class, 'export']);
            Route::post('/change-image/{diningTable}', [DiningTableController::class, 'changeImage']);
        });

        Route::prefix('table-orders')->name('table-orders.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TableOrderController::class, 'index']);
            Route::get('/show/{order}', [\App\Http\Controllers\Admin\TableOrderController::class, 'show']);
            Route::post('/change-status/{order}', [\App\Http\Controllers\Admin\TableOrderController::class, 'changeStatus']);
            Route::post('/change-payment-status/{order}', [\App\Http\Controllers\Admin\TableOrderController::class, 'changePaymentStatus']);
        });

        Route::prefix('stools')->name('stools.')->group(function () {
            Route::get('/', [StoolsController::class, 'index']);
            Route::get('/show/{stool}', [StoolsController::class, 'show']);
            Route::post('/', [StoolsController::class, 'store']);
            Route::match(['post', 'put', 'patch'], '/{stool}', [StoolsController::class, 'update']);
            Route::delete('/{stool}', [StoolsController::class, 'destroy']);
            Route::get('/export', [StoolsController::class, 'export']);
            Route::post('/change-image/{stool}', [StoolsController::class, 'changeImage']);
        });

        // admin/stools/...

        //nuevas rutas 23/02/2024 prefix admin

        Route::prefix('businessday')->name('businessday.')->group(function () {
            Route::get('/', [BusinessDayController::class, 'index']);
            Route::get('/show/{businessday}', [BusinessDayController::class, 'show']);
            Route::post('/', [BusinessDayController::class, 'store']);
            Route::match(['put', 'patch'], '/{businessday}', [BusinessDayController::class, 'update']);
            Route::delete('/{businessday}', [BusinessDayController::class, 'destroy']);

            Route::post('/array', [BusinessDayController::class, 'update_labor_array']);
        });

        // enpoint muertos (scheduleopeninghour, schedulereservation)
        Route::prefix('opening_hours')->name('opening_hours.')->group(function () {
            Route::get('/{branch}', [OpeningHourController::class, 'index']);
            Route::get('/show/{openingHour}', [OpeningHourController::class, 'show']);
            Route::post('/', [OpeningHourController::class, 'store']);
            Route::match(['put', 'patch'], '/{openingHour}', [OpeningHourController::class, 'update']);
            Route::delete('/{openingHour}', [OpeningHourController::class, 'destroy']);

            Route::post('/array', [OpeningHourController::class, 'store_array']);
            //Route::post('/create_week/{branch}', [OpeningHourController::class, 'createWeek']);
        });

        Route::prefix('reservation_hours')->name('reservation_hours.')->group(function () {
            Route::get('/{branch}', [ReservationHourController::class, 'index']);
            Route::get('/show/{reservationHour}', [ReservationHourController::class, 'show']);
            Route::post('/', [ReservationHourController::class, 'store']);
            Route::match(['put', 'patch'], '/days', [ReservationHourController::class, 'updateDays']);
            Route::match(['put', 'patch'], '/{reservationHour}', [ReservationHourController::class, 'update']);
            Route::delete('/{reservationHour}', [ReservationHourController::class, 'destroy']);

            Route::post('/array', [ReservationHourController::class, 'store_array']);
            //Route::post('/create_week/{branch}', [ReservationHourController::class, 'createWeek']);

        });

        Route::prefix('zone')->name('zone.')->group(function () {  //zonas para ubicar las mesas
            Route::get('/{branch}', [ZoneController::class, 'index']);
            Route::get('/show/{zone}', [ZoneController::class, 'show']);
            Route::post('/', [ZoneController::class, 'store']);
            Route::post('/check_if_zone_deleted', [ZoneController::class, 'check_if_zone_deleted']);
            Route::post('/restore', [ZoneController::class, 'restore']);
            Route::match(['post', 'put', 'patch'], '/{zone}', [ZoneController::class, 'update']);
            Route::delete('/{zone}', [ZoneController::class, 'destroy']);

            Route::post('/array', [ZoneController::class, 'store_array']);
        });

        Route::prefix('zone_bar')->name('zone_bar.')->group(function () {  //zonas para ubicar las mesas
            Route::post('/check_if_zone_deleted', [ZoneBarController::class, 'check_if_zone_deleted']);
            Route::get('/{branch}', [ZoneBarController::class, 'index']);
            Route::get('/show/{zone}', [ZoneBarController::class, 'show']);
            Route::post('/', [ZoneBarController::class, 'store']);
            Route::post('/restore', [ZoneBarController::class, 'restore']);
            Route::match(['post', 'put', 'patch'], '/{zone}', [ZoneBarController::class, 'update']);
            Route::delete('/{zone}', [ZoneBarController::class, 'destroy']);

            Route::post('/array', [ZoneBarController::class, 'store_array']);
        });


        Route::prefix('letter_section')->name('letter_section.')->group(function () {
            Route::get('/{branch}', [LetterSectionController::class, 'index']);
            Route::post('/{branch}', [LetterSectionController::class, 'store']);
            Route::post('/change_order/{letterSectionOne}/{letterSectionTwo}', [LetterSectionController::class, 'changeOrder']);
            Route::get('/show/{letterSection}', [LetterSectionController::class, 'show']);
            Route::post('/update/{letterSection}', [LetterSectionController::class, 'update']);
            Route::delete('/{letterSection}', [LetterSectionController::class, 'destroy']);
        });

        Route::prefix('method_payment')->name("method_payment.")->group(function (){
            Route::get('/', [MethodPaymentCompanyController::class, 'index']);
            Route::prefix('/save')->name("save.")->group(function (){
               Route::post("bank_account", [MethodPaymentCompanyController::class, 'saveBankAccount']);
               Route::post("paypal", [MethodPaymentCompanyController::class, 'savePaypal']);
               Route::post("stripe", [MethodPaymentCompanyController::class, 'saveStripe']);
            });
        });

        Route::apiResource('payment-methods', MethodPaymentController::class);


    });

    Route::prefix('frontend')->name('frontend.')->middleware([ApiKeyMiddleware::class, Localization::class])->group(function () {
        Route::prefix('setting')->name('setting.')->group(function () {
            Route::get('/', [SettingController::class, 'index']);
            Route::get('/logo', [SettingController::class, 'getLogo']);
            Route::post('/logo', [SettingController::class, 'storeLogo']);
        });

        Route::prefix('branch')->name('branch.')->group(function () {
            Route::get('/', [BranchController::class, 'index']);
            Route::get('/show/{branch}', [BranchController::class, 'show']);
        });

        Route::prefix('language')->name('language.')->group(function () {
            Route::get('/', [FrontendLanguageController::class, 'index']);
            Route::get('/show/{language}', [FrontendLanguageController::class, 'show']);
            // Route::match(['put', 'patch'],'/update/{language}', [FrontendLanguageController::class, 'setUserLanguage'])->middleware(['auth:sanctum']);
            Route::get('/user', [FrontendLanguageController::class, 'getUserLanguage'])->middleware(['auth:sanctum']);
            Route::match(['put', 'patch'],'user/update/{language}', [FrontendLanguageController::class, 'setUserLanguage'])->middleware(['auth:sanctum']);

        });

        Route::prefix('item')->name('item.')->group(function () {
            Route::get('/', [FrontendItemController::class, 'index']);
            // Route::get('/featured-items', [FrontendItemController::class, 'featuredItems']);
            Route::get('/popular-items', [FrontendItemController::class, 'mostPopularItems']);
        });

        Route::prefix('menu-food')->name('menu-food.')->group(function () {
            Route::get('/', [FrontendMenuFoodController::class, 'index']);
            // Route::get('/featured-menu-foods', [FrontendMenuFoodController::class, 'featuredMenuFoods']);
            Route::get('/popular-menu-foods', [FrontendMenuFoodController::class, 'mostPopularMenuFoods']);
        });

        Route::prefix('device-token')->name('device-token.')->middleware(['auth:sanctum'])->group(function () {
            Route::post('/web', [TokenStoreController::class, 'webToken']);
            Route::post('/mobile', [TokenStoreController::class, 'deviceToken']);
        });
    });

    Route::prefix('table')->name('table.')->middleware([ApiKeyMiddleware::class, Localization::class])->group(function () {

    //    Route::prefix('item-category')->name('item-category.')->group(function () {
    //        Route::get('/', [TableItemCategoryController::class, 'index']);
    //        Route::get('/show/{itemCategory:slug}', [TableItemCategoryController::class, 'show']);
    //    });

        Route::prefix('dining-table')->name('dining-table.')->group(function () {
            Route::get('/', [TableDiningTableController::class, 'index']);
            Route::get('/show/{frontendDiningTable:slug}', [TableDiningTableController::class, 'show']);
        });
    });

    require __DIR__.'/api_universal.php';
});
