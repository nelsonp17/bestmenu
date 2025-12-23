<?php

namespace App\Console\Commands;

use App\Models\Tenant; // Asegúrate que este es tu modelo Tenant
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LogoutAllUsersFromAllTenants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:logout-all-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cierra las sesiones de todos los usuarios en todos los tenants.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Iniciando el proceso para cerrar todas las sesiones de usuarios en todos los tenants...');

        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->info('No se encontraron tenants.');
            return 0;
        }

        $sessionDriver = config('session.driver');
        $this->info("Controlador de sesión detectado: {$sessionDriver}");

        foreach ($tenants as $tenant) {
            $this->line("Procesando tenant: {$tenant->id}");

            // Inicializar el contexto del tenant para que las rutas de almacenamiento sean correctas
            tenancy()->initialize($tenant);

            try {
                if ($sessionDriver === 'file') {
                    $this->logoutUsersFromFileSession($tenant);
                } elseif ($sessionDriver === 'redis') {
                    $this->logoutUsersFromRedisSession($tenant);
                } elseif ($sessionDriver === 'database'){
                    $this->logoutUsersFromDatabaseSession($tenant);
                }
                else {
                    $this->warn("El controlador de sesión '{$sessionDriver}' no está soportado directamente por este script para el tenant {$tenant->id}. Deberás implementar la lógica manualmente.");
                }
            } catch (\Exception $e) {
                $this->error("Error procesando el tenant {$tenant->id}: " . $e->getMessage());
                Log::error("Error al cerrar sesiones para tenant {$tenant->id}: " . $e->getMessage());
            }

            // Volver al contexto central si es necesario, aunque para este comando puede no serlo
            // tenancy()->end();
        }

        $this->info('Proceso completado.');
        return 0;
    }

    protected function logoutUsersFromFileSession(Tenant $tenant)
    {
        // La ruta de las sesiones para un tenant específico
        // storage/framework/sessions/ (para el tenant actual en contexto)
        $sessionPath = session()->getHandler()->getPath();

        if (File::isDirectory($sessionPath)) {
            $files = File::glob($sessionPath . '/*');
            $deletedCount = 0;
            foreach ($files as $file) {
                // Evitar borrar archivos que no sean de sesión (ej. .gitignore)
                if (File::isFile($file) && Str::length(File::name($file)) >= 40) { // Los IDs de sesión suelen tener 40 caracteres
                    if (File::delete($file)) {
                        $deletedCount++;
                    }
                }
            }
            $this->info("Tenant {$tenant->id}: {$deletedCount} archivos de sesión eliminados de {$sessionPath}.");
        } else {
            $this->warn("Tenant {$tenant->id}: Directorio de sesiones no encontrado en {$sessionPath}.");
        }
    }

    protected function logoutUsersFromRedisSession(Tenant $tenant)
    {
        $redis = Redis::connection(config('session.connection')); // Usa la conexión de Redis definida para sesiones
        $prefix = config('session.prefix', config('cache.prefix', Str::slug(env('APP_NAME', 'laravel'), '_') . '_database_'));
        $prefix .= config('session.cookie') . ':'; // El prefijo completo suele ser algo como 'laravel_session_tu_cookie_de_sesion:'

        $keys = $redis->keys($prefix . '*');
        $deletedCount = 0;
        if (!empty($keys)) {
            foreach ($keys as $key) {
                $keyWithoutConnectionPrefix = Str::after($key, config('database.redis.options.prefix', ''));
                if ($redis->del($keyWithoutConnectionPrefix)) {
                    $deletedCount++;
                }
            }
        }
        $this->info("Tenant {$tenant->id}: {$deletedCount} claves de sesión de Redis eliminadas con el prefijo '{$prefix}'.");
    }

    protected function logoutUsersFromDatabaseSession(Tenant $tenant)
    {
        $sessionTable = config('session.table', 'sessions'); // Obtiene el nombre de la tabla de sesiones

        if (Schema::hasTable($sessionTable)) {
            $deletedCount = DB::table($sessionTable)->delete(); // delete() devuelve el número de filas afectadas
            $this->info("Tenant {$tenant->id}: {$deletedCount} sesiones eliminadas de la tabla '{$sessionTable}'.");
        } else {
            $this->warn("Tenant {$tenant->id}: La tabla de sesiones '{$sessionTable}' no fue encontrada en su base de datos.");
        }
    }
}
