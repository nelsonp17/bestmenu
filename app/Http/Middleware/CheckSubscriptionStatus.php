<?php

namespace App\Http\Middleware;

use App\Models\Service;
use App\Services\Central\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route as RouteFacade; // Renombrado para evitar conflicto
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Accedemos al tenant actual
        $tenant = tenant();
        $company_id = $tenant->tenancyCompany->company->id;

        if (!empty($tenant)) {
            $service = new SubscriptionService();
            tenancy()->central(function () use ($service, $company_id) {
                $serviceFind = Service::where("name", 'Gestión de restaurantes')->first();

                // Asegurarse de que el servicio fue encontrado antes de usarlo
                if ($serviceFind) {
                    $service->checkSubscription([
                        'company_id' => $company_id,
                        'service_id' => $serviceFind->id,
                    ]);
                }

            });



            if( $service->_checkSubscription ){
                return $next($request);
            }else{
                if (RouteFacade::currentRouteName() !== 'subscription-expiration') {
                    return redirect()->route('subscription-expiration');
               }
            }

        }

//        if (!empty($tenant)) {
//            $t = \App\Http\Controllers\Central\SubscriptionController::viewStatusTenantStatic($tenant->id);
//
//            if( $t['status'] == 'ACTIVE' ){
//                return $next($request);
//            }elseif( $t['status'] == 'EXPIRED' || $t['status'] == 'SUSPENDED' || $t['status'] == 'INACTIVE' || $t['status'] == 'MARKED FOR DELETION' || $t['status'] == 'ELIMINATION PROCESS' || $t['status'] == 'DELETED' ){
//                // Evitar bucles de redirección si ya estamos en la página de expiración
//                if (RouteFacade::currentRouteName() !== 'subscription-expiration') {
//                    return redirect()->route('subscription-expiration');
//                }
//            }
//
//        }

        return $next($request);
    }
}
