<?php

namespace App\Jobs;

use App\Models\Menu;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class UpdateTenantMigrationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $tenantIds;

    /**
     * Create a new job instance.
     *
     * @param array $tenantIds
     */
    public function __construct(array $tenantIds)
    {
        $this->tenantIds = $tenantIds;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        if (empty($this->tenantIds)) {
            Log::info('UpdateTenantMigrationsJob: No tenant IDs provided, skipping.');
            return;
        }

        $idsString = implode(',', $this->tenantIds);
        Log::info("UpdateTenantMigrationsJob: Iniciando proceso de migración para tenants: " . $idsString);

        $success = false;
        $allMigrationsSuccessful = true;
        // 1. Poner tenants en modo mantenimiento
        foreach ($this->tenantIds as $id) {
            try {
                $tenant = Tenant::find($id);
                if ($tenant) {
                    $tenant->putDownForMaintenance();
                    Log::info("UpdateTenantMigrationsJob: Tenant $id puesto en modo mantenimiento.");
                } else {
                    Log::warning("UpdateTenantMigrationsJob: Tenant $id no encontrado al intentar poner en mantenimiento.");
                }

                //
                Log::info("UpdateTenantMigrationsJob: Ejecutando 'tenants:migrate --tenants=$tenant->id'");
                $exitCode = Artisan::call("tenants:migrate", ['--tenants' => $tenant->id]);

                if ($exitCode === 0) {
                    Log::info("UpdateTenantMigrationsJob: Migraciones para tenant ($tenant->id) ejecutadas exitosamente.");
                } else {
                    Log::error("UpdateTenantMigrationsJob: Error al ejecutar las migraciones para tenant ($tenant->id). Código de salida: $exitCode. Output: " . Artisan::output());
                    $allMigrationsSuccessful = false;
                }

                // Eliminamos el menu 'Settings' si existe
                $tenant->run(function ($tenantInstance) {
                    // Corremos las operaciones al nivel del scope de este tenant
                    $deletedRows = DB::table('menus')
                                     ->where('name', 'Settings')
                                     ->limit(1) // Para asegurar que solo se borre uno, similar al comportamiento original de $menu[0]->delete()
                                     ->delete();
                    if ($deletedRows > 0) {
                        Log::info("UpdateTenantMigrationsJob: Tenant {$tenantInstance->id}: Menu 'Settings' eliminado.");
                    }

                    // Agregamos otros registros al menu
                    $menuItemsData = [
                        [
                            'name' => 'ClientSubscription',
                            'language' => 'subscription',
                            'url' => '#', // O la URL que corresponda
                            'icon' => 'lab', // O el ícono que corresponda
                            'status' => 1, // Asumiendo que el status es 1
                            'parent' => 0,
                            'type' => 1, // Asumiendo 1 para true
                            'priority' => 100, // Si tienes este campo
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                        [
                            'name' => 'contracted plan',
                            'language' => 'contracted_plan',
                            'url' => 'contracted-plan', // O la URL que corresponda
                            'icon' => 'lab lab-sales-report', // O el ícono que corresponda
                            'status' => 1, // Asumiendo que el status es 1
                            'parent' => 26,
                            'type' => 1,
                            'priority' => 100,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                        [
                            'name' => 'payment method',
                            'language' => 'payment_method',
                            'url' => 'payment-method', // O la URL que corresponda
                            'icon' => 'lab lab-transactions', // O el ícono que corresponda
                            'status' => 1, // Asumiendo que el status es 1
                            'parent' => 26, // Mismo orden que 'contracted plan', ajusta si es necesario
                            'type' => 1,
                            'priority' => 100,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                    ];
                    $itemsInsertedCount = 0;
                    $itemsSkippedCount = 0;

                    foreach ($menuItemsData as $itemData) {
                        // Verificamos si ya existe un item con el mismo language
                        $exists = DB::table('menus')
                                    ->where('language', $itemData['language'])
                                    ->first();

                        if (!$exists) {
                            // Si no existe, lo insertamos
                            try {
                                DB::table('menus')->insert([
                                    // Aseguramos que created_at y updated_at se añaden aquí
                                    ...$itemData, // Spread operator para incluir todos los datos del item
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                $itemsInsertedCount++;
                            } catch (\Exception $e) {
                                Log::error("UpdateTenantMigrationsJob: Tenant {$tenantInstance->id}: Error al insertar item de menú '{$itemData['slug']}': " . $e->getMessage());
                            }
                        } else {
                            $itemsSkippedCount++;
                        }
                    }

                    if ($itemsInsertedCount > 0) {
                        Log::info("UpdateTenantMigrationsJob: Tenant {$tenantInstance->id}: {$itemsInsertedCount} nuevos items de menú agregados.");
                        Artisan::call('tenants:logout-all-users');
                    }
                    if ($itemsSkippedCount > 0) {
                        Log::info("UpdateTenantMigrationsJob: Tenant {$tenantInstance->id}: {$itemsSkippedCount} items de menú ya existían y fueron omitidos.");
                    }
                    if ($itemsInsertedCount === 0 && $itemsSkippedCount === 0 && !empty($menuItemsData)) {
                         Log::info("UpdateTenantMigrationsJob: Tenant {$tenantInstance->id}: No se procesaron items de menú (lista vacía o todos fallaron).");
                    }
                });




                $tenant->update(['maintenance_mode' => null]);


            } catch (\Exception $e) {
                Log::error("UpdateTenantMigrationsJob: Error al poner tenant $id en mantenimiento: " . $e->getMessage());
            }
        }

        if ($allMigrationsSuccessful) {
            $success = true;
            $message = "Todas las migraciones de los tenants se actualizaron correctamente.";
        } else {
            $message = "Error al actualizar algunas o todas las migraciones de los tenants. Revise los logs.";
        }

        Log::info("UpdateTenantMigrationsJob: Proceso de migración para tenants ($idsString) finalizado.");
        Redis::publish('queue', json_encode([
            'message' => $message,
            'job' => "UpdateTenantMigrationsJob",
            'data' => [],
            'success' => $success,
            'created_at' => now(),
        ]));
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("UpdateTenantMigrationsJob falló para los tenants: " . implode(',', $this->tenantIds) . ". Error: " . $exception->getMessage());
    }
}
