<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class NotificacionMailResource extends JsonResource
{

    public $info;

    public function __construct($info)
    {
        parent::__construct($info);
        $this->info = $info;
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request) : array
    {
        
        return [
            "notificacionMail_asunto"       => $this->info['notificacionMail_asunto'] ?? "FACTURA",
            "notificacionMail_mensaje"       => $this->info['notificacionMail_mensaje'] ?? "Adjunto le enviamos su factura."
        ];
    }

}
