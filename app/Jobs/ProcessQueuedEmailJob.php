<?php

namespace App\Jobs;

use App\Http\Controllers\SendEmailController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProcessQueuedEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $methodName;
    protected array $requestData;

    /**
     * Create a new job instance.
     *
     * @param string $methodName El nombre del método/plantilla a usar.
     * @param array $requestData Los datos de la solicitud para el correo.
     */
    public function __construct(string $methodName, array $requestData)
    {
        $this->methodName = $methodName;
        $this->requestData = $requestData;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            $emailController = app(SendEmailController::class);
            $emailController->methodName = $this->methodName;

            $request = new Request($this->requestData);
            $emailController->send($request);

            Log::info("ProcessQueuedEmailJob: Correo procesado para '{$this->methodName}' con datos:", $this->requestData);

        } catch (\Exception $e) {
            Log::error("ProcessQueuedEmailJob: Error al procesar correo para '{$this->methodName}'. Mensaje: " . $e->getMessage(), [
                'methodName' => $this->methodName,
                'requestData' => $this->requestData,
                'exception' => $e
            ]);
            // Opcional: Reintentar el job si es apropiado, o marcarlo como fallido.
            $this->fail($e);
        }
    }
}
