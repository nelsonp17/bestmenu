<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case ACTIVE = 'active'; // Estado inicial cuando se crea el tenant, ya sea que la suscripción o trial o demo este activa
    case CANCELLED = 'cancelled'; // Estado cuando el usuario ha cancelado la subscripción
    case TRIAL = 'trial'; // Estado de prueba
    case EXPIRED_TRIAL = 'expired_trial'; // Cuando expiro el tiempo de prueba o la suscripción
    case DEMO = 'demo'; // Estado de demo
    case SUSPENDED = 'suspended'; // Estado suspendido, el cliente no ha cancelado el pago a tiempo
    case PENDING = 'pending';
}
