<?php

namespace App\Jobs;

use App\Http\Controllers\BackupDatabaseController;
use App\Models\CentralUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BackupDBJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $dbname = "";
    /**
     * Create a new job instance.
     */
    public function __construct(string $dbname)
    {
        $this->dbname = $dbname;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try{
            $controller = new BackupDatabaseController();
            $user = CentralUser::first();
            $controller->backupLogic($this->dbname, $user->id);

            Log::info("Operación terminada, tenant agregado");
        }catch (\Exception $e){
            Log::error("error al ejecutar el backup de la base de datos {$this->dbname}: {$e->getMessage()}");
        }
    }
}
