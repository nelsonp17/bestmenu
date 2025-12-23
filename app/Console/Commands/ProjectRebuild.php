<?php

namespace App\Console\Commands;

use App\Http\Controllers\Image\StorageController;
use App\Models\Country;
use App\Services\LetterSectionService;
use Appwrite\AppwriteException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProjectRebuild extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'project:rebuild {--reset} {--build} {--clear-bucket}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando para reconstruir el proyecto, no restablece GeoData';

    /**
     * Execute the console command.
     * @throws AppwriteException
     */
    public function handle()
    {
        $reset = $this->option("reset");
        $build = $this->option("build");
//        $onlyAssociateItem =  $this->option("only-associate-item"); // asociar items a un section
        $clearBucket =  $this->option("clear-bucket"); // Limpiando bucket (Esta acción no se puede deshacer)

        if($reset){
            $this->info("Ejecutando migrate:reset");
            Artisan::call('migrate:reset');

        }
        if(!empty($clearBucket)){
            $manager = new StorageController();
            $this->info("Limpiando bucket (Esta acción no se puede deshacer)");
            $r = $manager->clearBucket();
            $this->info("Resultado: ". $r);
            $manager->truncate();
        }
        if(!empty($build)){

            $this->info("Ejecutando migraciones");
            Artisan::call('migrate');

            $this->info("Desactivar todos los países excepto España");
            // Desactivar todos los países excepto el que tiene cod_country = 782
            Country::whereNot('cod_country', 782)->update(['enable' => false]);
            Country::where('cod_country', 782)->update(['enable' => true]);

            /*$this->info("Asociando Carta a por lo menos una Sección");
            $letterSectionService = new LetterSectionService();
            $letterSectionService->asociarItems();*/
        }

        /*if(!empty($onlyAssociateItem)){
            $this->info("Asociando Carta a por lo menos una Sección");
            $letterSectionService = new LetterSectionService();
            $letterSectionService->asociarItems();
        }*/

        if(!empty($build)){
            $this->info("Ejecutando install seeder");
            Artisan::call('db:seed InstallCentralSeeder --force');
        }

        return Command::SUCCESS;
    }
}
