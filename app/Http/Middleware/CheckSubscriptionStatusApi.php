<?php

namespace App\Http\Middleware;

use App\Models\Service;
use App\Models\Tenant;
use App\Services\Central\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route as RouteFacade; // Renombrado para evitar conflicto
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionStatusApi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Accedemos al tenant actual
        if ($tenant = tenant()) {
            $company_id = $tenant->tenancyCompany->company->id;
            $service = new SubscriptionService();
            tenancy()->central(function () use ($service, $company_id) {
                $serviceFind = Service::where("name", 'Gestión de restaurantes')->first();
                $service->checkSubscription([
                    'company_id' => $company_id,
                    'service_id' => $serviceFind->id,
                ]);
            });


            if( $service->_checkSubscription ){
                return $next($request);
            }else{
                return response()->json([
                    'message' => 'Su suscripción ha expirado, no tiene acceso al sistema',
                    'error' => 'Su suscripción ha expirado, no tiene acceso al sistema',
                ], 422);
            }

        }

        return response()->json([
            'message' => 'Tenant no encontrado o no se pudo inicializar.',
            'error' => 'Tenant not found.',
        ], 404);
    }
}
