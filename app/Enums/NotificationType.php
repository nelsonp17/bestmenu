<?php

namespace App\Enums;

enum NotificationType
{
    //Aqui tendremos los enum de los tipos de notificaciones
    const ADMIN          = 1;//solo al administrador de la empresa
    const GLOBAL       = 2;//a todos los usuarios del tenant
    const PARTICULAR         = 3;//a usuarios especificos
}
