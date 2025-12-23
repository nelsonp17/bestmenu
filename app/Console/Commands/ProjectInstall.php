<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Services\LetterSectionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProjectInstall extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'project:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando para instalar desde cero';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $total = "5";
        $this->info("Paso 1/$total: Ejecutando migraciones");
        Artisan::call('migrate');

        $this->info("Paso 2/$total: Ejecutando seeder");
        Artisan::call('db:seed InstallCentralSeeder --force');

        $this->info("Paso 3/$total: Desactivar todos los países excepto España");
        // Desactivar todos los países excepto el que tiene cod_country = 782
        Country::whereNot('cod_country', 782)->update(['enable' => false]);
        Country::where('cod_country', 782)->update(['enable' => true]);

//        $this->info("Paso 4/$total: Asociando Carta a por lo menos una Sección");
//        $letterSectionService = new LetterSectionService();
//        $letterSectionService->asociarItems();

        $this->info("Paso 4/$total: Ejecutando seeder de otras imagenes");
        Artisan::call('db:seed StorageGeneralSeeder --force');

        // $this->info("Pago 5/$total Ejecutando migraciones diner");
        // Artisan::call('migrate --path=database/migrations/diner');
        // Artisan::call('db:seed AllowedOriginDinerSeeder --force');

        return Command::SUCCESS;
    }
}
