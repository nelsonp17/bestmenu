<?php


use App\Http\Controllers\Frontend\RootController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//
//Route::prefix('install')->name('installer.')->middleware(['web'])->group(function () {
//    Route::get('/', [InstallerController::class, 'index'])->name('index');
//    Route::get('/requirement', [InstallerController::class, 'requirement'])->name('requirement');
//    Route::get('/permission', [InstallerController::class, 'permission'])->name('permission');
//    Route::get('/license', [InstallerController::class, 'license'])->name('license');
//    Route::post('/license', [InstallerController::class, 'licenseStore'])->name('licenseStore');
//    Route::get('/site', [InstallerController::class, 'site'])->name('site');
//    Route::post('/site', [InstallerController::class, 'siteStore'])->name('siteStore');
//    Route::get('/database', [InstallerController::class, 'database'])->name('database');
//    Route::post('/database', [InstallerController::class, 'databaseStore'])->name('databaseStore');
//    Route::get('/final', [InstallerController::class, 'final'])->name('final');
//    Route::get('/final-store', [InstallerController::class, 'finalStore'])->name('finalStore');
//});

//Route::get('/', function () {
//    return "hola";
//});


//Route::get('/publish-event', [\App\Http\Controllers\Admin\ReserveController::class, 'publishEvent'])->name('publish.event');
Route::post('/publish-event', [\App\Http\Controllers\Admin\ReserveController::class, 'publishEvent'])->name('publish.event');

Route::get('/', [RootController::class, 'index'])->name('home.');
Route::get('/login', function (){
    return response()->json(['errors' => 'unauthenticated'], 401);
})->name('login');
Route::get('/check-email-superadmin', [RootController::class, 'checkEmailSuperadmin']);

Route::get('/testing_router', [\App\Http\Controllers\TestingController::class, 'index']); // ASOCIAR TODAS LAS RUTAS A POR LO MENOS UN ITEM REGISTRADO
Route::get("/images/qr/view", [\App\Http\Controllers\Image\SvgViewerController::class, 'index']);


Route::get('/download/{filename}', function (string $filename) {
    return tenancy()->central(function () use ($filename) {
        // Construye la ruta absoluta al archivo dentro de la carpeta de storage.
        $path = storage_path("app/public/app_versions/$filename");
        // Verifica si el archivo realmente existe para evitar errores.
        if (!File::exists($path)) {
            abort(404, 'File not found.');
        }
        // Usa el helper de respuesta para descargar el archivo desde una ruta absoluta.
        return response()->download($path);
    });
})->name('download-app');

Route::prefix('api')->name('api.')->group(function () {
    require __DIR__.'/api_central.php';
});


//use Illuminate\Support\Facades\Route;
//use Inertia\Inertia;

//Route::get('/', function () {
//    return Inertia::render('Welcome');
//})->name('home');
//
//Route::get('dashboard', function () {
//    return Inertia::render('Dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

//require __DIR__.'/settings.php';
//require __DIR__.'/auth.php';
//require __DIR__.'/api.php';

//Route::middleware(['web'])->group(function () {
//    Route::post('graphql', GraphQLController::class);
//});
