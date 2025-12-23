<?php

namespace App\Enums;

interface StatusIn
{

//    @enum core.companies.status [
//         *       'ACTIVE', <- Estado inicial cuando se crea el tenant, ya sea que la suscripción o trial o demo este activa
//         *       'EXPIRED', <- Cuando expiro el tiempo de prueba o la suscripción, pasará a MARKED FOR DELETION dentro de 3 meses
//         *       'SUSPENDED' <- Cuando un usuario superadmin desactiva manualmente el tenant por caucas como "remodelación del restaurante"

//         *       ######### Estados automáticos
//         *       'MARKED FOR DELETION', <- Se marcó para eliminar y el sistema lo hará dentro de las siguientes, 2 meses. Pasado 1 mes cambia a ELIMINATION PROCESS donde respalda la base de datos
//         *       'ELIMINATION PROCESS' <- Le quedan 1 mes para reanudar el servicio o será eliminada su instancia. En este punto se crea el respaldo de la base de datos
//         *
//         *       ######### Estado que llega de forma manual o automática
//         *       'DELETED', <- Cuando un tenant esta elimina y posteriormente su base de datos
//         * ];
    const EXPIRED   = 'EXPIRED';
    const ACTIVE = 'ACTIVE';
    const DELETED = 'DELETED';
    const SUSPENDED = 'SUSPENDED';
    const MARKED_FOR_DELETION = 'MARKED FOR DELETION';
    const ELIMINATION_PROCESS = 'ELIMINATION PROCESS';
}
