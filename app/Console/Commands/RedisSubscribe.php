<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\ReserveController;
use App\Http\Requests\PaginateRequest;
use App\Models\Branch;
use App\Models\Mobile\Reserve;
use App\Models\Tenant;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
class RedisSubscribe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:redis-subscribe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Subscribe to a Redis channel';

    public function limpiarCadenaJson(string $cadenaConEscape): string
    {
        // 1. Quitar los saltos de línea (\\n) y las tabulaciones (\\t)
        //    Esto convierte los caracteres literales \n, \t, etc. en su representación real.
        $cadenaLimpia = str_replace('\n', "", $cadenaConEscape);
        $cadenaLimpia = str_replace('\t', "", $cadenaLimpia);
        $cadenaLimpia = stripslashes($cadenaLimpia);

        $cadenaLimpia = trim($cadenaLimpia);
        if($cadenaLimpia == '.'){
            return "";
        }
        return trim($cadenaLimpia, "\"");
    }

    public function reserve($json): ?array
    {
        $this->info("La clase es una reserva");
        $tenant_id = $json['tenant_id'];
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            $this->error("ERROR: No se pudo encontrar el tenant o el dominio para el tenant_id: {$tenant_id}");
            return null;
        }

        $webhook = $json['webhook'];
        switch ($webhook){
            case "get_hours":
                $this->info("webhook es get_hours");
                $data = $tenant->run(function () use ($json) {
                    return (new ReserveController())->getAvailableSlotsForDateArray($json['branch_id'], $json['date']);
                });
                $eventData = ["event" => "get_hours", "data" => $data];
                break;

            case "get_dates":
                $this->info("webhook es get_dates");
                $data = $tenant->run(function () use ($json) {
                    return (new ReserveController())->getAvailableDatesArray(new PaginateRequest(), $json['branch_id']);
                });
                $eventData = ["event" => "get_dates", "data" => $data];
                break;

            case "new_reservation":
                $this->info("webhook es new_reservation");
                $data = $tenant->run(function () use ($json) {
                    return (new ReserveController())->storeLogic($json);
                });
                $eventData = ["event" => "new_reservation", "data" => $data];
                break;

            case "delete":
                $this->info("webhook es delete");
                $data = $tenant->run(function () use ($json) {
                    $reserve = Reserve::find($json['reserve_id']);
                    return (new ReserveController())->destroyLogic($reserve, $json);
                });
                $eventData = ["event" => "delete", "data" => $data];
                break;

            case "update":
                $this->info("webhook es update");
                $data = $tenant->run(function () use ($json) {
                    $reserve = Reserve::find($json['reserve_id']);
                    return (new ReserveController())->updateLogic($json, $reserve);
                });
                $eventData = ["event" => "update", "data" => $data];
                break;

            case "change_status":
                $this->info("webhook es change_status");
                $data = $tenant->run(function () use ($json) {
                    return (new ReserveController())->changeStateArray($json['reserve_id'], $json['status']);
                });
                $eventData = ["event" => "change_status", "data" => $data];
                break;

            case "dining_table_free":
                $this->info("webhook es dining_table_free");
                $data = $tenant->run(function () use ($json) {
                    return (new ReserveController())->diningTableFreeArray($json['date'], $json['hour'], $json['branch_id'], $json['zones_id'], $json['zones_bar_id']);
                });
                $eventData = ["event" => "dining_table_free", "data" => $data];
                break;

            default:
                $this->error("Webhook desconocido: {$webhook}");
                return null;
        }

        return $eventData;

    }
    public function sendMessage($eventData, $json, $url): void
    {
        if ($eventData) {
            $eventData['connection_id'] = $json['connection_id'];

            if(isset($json['branch_id'])){
                $eventData['branch_id'] = $json['branch_id'];
            }
            if(isset($json['tenant_id'])){
                $eventData['tenant_id'] = $json['tenant_id'];
            }
            if(isset($json['scope_global'])){
                $eventData['scope_global'] = $json['scope_global'];
            }

            $payload = json_encode($eventData);
            $this->info("Enviando a {$url} con payload:");
            $this->info($payload);

            $response = Http::post($url, [
                'channel' => 'mobile_notification',
                'payload' => $payload,
            ]);

            if ($response->failed()) {
                $this->error("Error al enviar el evento vía HTTP: " . $response->body());
            } else {
                $this->info("Evento enviado correctamente vía HTTP.");
            }
        }
    }

    public function handle(): void
    {
        $this->info('Listening for messages...');

        // Redis subscribes to the 'laravel_request' channel
        Redis::subscribe(['laravel_request'], function ($message) {
            $this->info("Received message");
            // Aquí puedes agregar la lógica para procesar el mensaje
            try{
                // Obtiene el dominio de las variables .env para enviar el mensaje por http
                $domain = env('APP_URL');
                // Construye la URL para enviar el mensaje
                $url = "$domain/publish-event";

                // Limpia la cadena JSON
                $clean_message = $this->limpiarCadenaJson($message);
                if(empty($clean_message)) return;

                // Decodifica la cadena JSON
                $this->info($clean_message);
                $json = json_decode($clean_message, true);

                // Si el json no es un array de php válido va error
                if (!is_array($json)) {
                    $this->error("ERROR: No se pudo decodificar el JSON. Mensaje recibido: {$message}");
                    return;
                }

                if(!array_key_exists("class", $json)){
                    return;
                }


                // Clase reservación
                if($json['class']=='reserve'){
                    // Debe tener un, id de conexión para operar en reservas
                    if (empty($json['connection_id'])){
                        $this->error("Para continuar necesito un id de conexión");
                        return;
                    }
                    // Procesa todas las peticiones de reserva
                    $eventData = $this->reserve($json);

                    if($eventData){
                        // Envía el mensaje
                        $this->sendMessage($eventData, $json, $url);
                    }

                }
            }catch(Exception $e){
                // Manejar la excepción
                Log::error($e->getMessage());
                $this->error("ERROR: Ha ocurrido un error: {$e->getMessage()}");
            }
        });
    }
}
