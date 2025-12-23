<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log; // Importante para obtener el canal/path
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

/**
 * Usa el Comando: Ahora puedes ejecutar tu nuevo comando desde la terminal:
 * php artisan log:tail
 *
 * Especificar número de líneas iniciales:
 * php artisan log:tail --lines=50
 *
 * Especificar un canal de log diferente (si tienes configurados varios canales en config/logging.php):
 * php artisan log:tail --channel=mi_canal_custom
 *
 * En tiempo real:
 * php artisan log:tail --f=true
 *
 * Combinar opciones:
 * php artisan log:tail --channel=mi_canal_custom --lines=100
 *
 */
class TailLogCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // Define cómo llamarás al comando y sus opciones/argumentos
    protected $signature = 'log:tail
                            {--lines=10 : Number of lines to show initially}
                            {--channel= : Specify the log channel (uses default if not specified)}
                            {--f= : Follow the log file (tail -f)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tail the Laravel log file ';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $logPath = $this->getLogFilePath();

        if (!$logPath || !file_exists($logPath)) {
            $this->error("Log file not found at path: " . ($logPath ?: 'Could not determine path'));
            return Command::FAILURE;
        }

        $lines = $this->option('lines');
        $f = $this->option('f');

        $this->info("Tailing log file: {$logPath}");
        $this->info("Showing last {$lines} lines initially. Press Ctrl+C to exit.");
        $this->line(''); // Add a blank line for spacing

        // Construye el comando 'tail'
        // Usamos '-F' en lugar de '-f' porque '-F' maneja mejor la rotación de logs
        // (si el archivo es renombrado o recreado, 'tail -F' lo sigue)
        if ($f) {
            $command = ['tail', '-F', '-n', $lines, $logPath];
        } else {
            $command = ['tail', '-n', $lines, $logPath];
        }

        // Crea y ejecuta el proceso
        $process = new Process($command);

        try {
            // Ejecuta el proceso y pasa la salida directamente a la consola
            //$process->setTty(Process::isTtySupported()); // Mantiene colores si es posible
            $process->setTimeout(null); // Sin tiempo límite

            // Ejecuta con una función callback para mostrar la salida en tiempo real
            $process->run(function ($type, $buffer) {
                // Simplemente escribe el buffer a la salida estándar del comando
                $this->output->write($buffer);
            });

            // Aunque run() con callback bloquea, verificamos por si acaso hubo un error no capturado por la excepción
            if (!$process->isSuccessful()) {
                $this->error('The tail process failed.');
                $this->error($process->getErrorOutput());
                return Command::FAILURE;
            }

            return Command::SUCCESS;

        } catch (ProcessFailedException $exception) {
            $this->error("The tail command failed: {$exception->getMessage()}");
            return Command::FAILURE;
        } catch (\Exception $e) {
            $this->error("An unexpected error occurred: {$e->getMessage()}");
             return Command::FAILURE;
        }
    }

    /**
     * Get the path to the log file based on the channel or default.
     *
     * @return string|null
     */
    protected function getLogFilePath(): ?string
    {
        $channelName = $this->option('channel') ?: config('logging.default');
        $channelConfig = config("logging.channels.{$channelName}");

        if (!$channelConfig) {
            $this->warn("Logging channel '{$channelName}' not found in configuration.");
            return null;
        }

        // Intenta obtener la ruta del driver 'single' o 'daily' que son los más comunes
        if (isset($channelConfig['driver']) && in_array($channelConfig['driver'], ['single', 'daily'])) {
            return $channelConfig['path'] ?? storage_path('logs/laravel.log'); // Fallback por si 'path' no está definido
        }

        // Si es stack, intenta encontrar el primer canal 'single' o 'daily' dentro del stack
         if (isset($channelConfig['driver']) && $channelConfig['driver'] === 'stack') {
             foreach ($channelConfig['channels'] as $stackChannelName) {
                 $stackChannelConfig = config("logging.channels.{$stackChannelName}");
                 if (isset($stackChannelConfig['driver']) && in_array($stackChannelConfig['driver'], ['single', 'daily'])) {
                     return $stackChannelConfig['path'] ?? storage_path('logs/laravel.log');
                 }
             }
         }

        $this->warn("Could not determine log file path for channel '{$channelName}'. Falling back to default.");
        // Fallback general si no se pudo determinar
        return storage_path('logs/laravel.log');
    }
}
