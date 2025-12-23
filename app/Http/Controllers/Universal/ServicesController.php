<?php

namespace App\Http\Controllers\Universal;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ServicesController extends CrudAbstract
{
    public function index(PaginateRequest $request)
    {
        return tenancy()->central(function() use ($request) {
            return $this->parentIndex($request);
        });
    }
    public function store(ServiceRequest $request)
    {
        return $this->parentStore($request);
    }
    public function calculeAmount(Request $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () {
            $ids = $this->request->input('selected_service_ids', []);
            $cycles = $this->request->input('service_specific_billing_cycles', []);
            $plans = $this->request->input('plans', []);
            $extras = $this->request->input('extras', []);
            $structuredServices = [];

            if (!is_array($ids)) {
                $ids = [];
            }

            if (!is_array($cycles) && !is_object($cycles)) {
                $cycles = [];
            }
            if (!is_array($plans) && !is_object($plans)) {
                $plans = [];
            }

            // 1. Estructurar los datos de entrada
            foreach ($ids as $serviceId) {
                $serviceIdKey = (string)$serviceId;
                $cycle = null;
                $plan = null;

                if (is_array($cycles) && array_key_exists($serviceIdKey, $cycles)) {
                    $cycle = $cycles[$serviceIdKey];
                } elseif (is_object($cycles) && property_exists($cycles, $serviceIdKey)) {
                    $cycle = $cycles->{$serviceIdKey};
                }

                if (is_array($plans) && array_key_exists($serviceIdKey, $plans)) {
                    $plan = $plans[$serviceIdKey];
                } elseif (is_object($plans) && property_exists($plans, $serviceIdKey)) {
                    $plan = $plans->{$serviceIdKey};
                }

                $structuredServices[] = [
                    'id' => $serviceId, // Aseguramos que el ID sea un entero
                    'billing_cycle' => $cycle,
                    'plan'=> $plan
                ];
            }

            // Inicializar el costo de extras
            $extraCost = 0;

            $servicesBreakdown = [];
            $grandTotal = 0;
            $currency = ''; // Moneda por defecto, se intentará obtener del primer servicio

            foreach ($structuredServices as $selectedServiceInfo) {
                $serviceModel = Service::find($selectedServiceInfo['id']);

                if (!$serviceModel) {
                    $servicesBreakdown[] = [
                        'service_id' => $selectedServiceInfo['id'],
                        'error' => 'Servicio no encontrado.',
                        'subtotal' => 0,
                    ];
                    continue;
                }

                // Asumimos que el atributo 'plan' en tu modelo Service es un JSON
                // y está casteado a array en el modelo. Ejemplo:
                // protected $casts = ['plan' => 'array'];
                // Y que tiene una estructura como:
                // { "plans": [ {"name": "Básico", "price": "10.99"}, {"name": "Premium", "price": "20.99"} ], "currency": "USD" }
                $servicePlanData = $serviceModel->plan;
                $basePrice = 0;
                $foundPlanInModel = false;

                if (isset($servicePlanData['plans']) && is_array($servicePlanData['plans'])) {
                    foreach ($servicePlanData['plans'] as $planDetail) {
                        if(empty($currency)){
                            $currency = $planDetail['currency'];
                        }
                        if (isset($planDetail['name']) && $planDetail['name'] === $selectedServiceInfo['plan'] && isset($planDetail['price'])) {

                            // costos extras
                            if (is_array($extras)) {
                                // usuarios extras
                                $functions = $planDetail['functions'];
                                if(isset($extras['user_extra']) && isset($functions['user_extra']['enabled']) && $functions['user_extra']['enabled'] ){
                                    $coste = (float) $functions['user_extra']['price'];
                                    $userExtra = (int)$extras['user_extra'];
                                    $extraCost = $userExtra * $coste;
                                }
                            }

                            // Sumamos el precio
                            $basePrice = (float)$planDetail['price'];

                            $descuento = 0;
                            // Si el descuento por año es aplicable y el ciclo de facturación es por año
                            if($servicePlanData['apply_discount_per_year'] === true && $selectedServiceInfo['billing_cycle'] === '1 year'){
                                // aplicamos el descuento
                                $descuento = (int) $planDetail['discount_per_year'];
                                $descuento = $descuento / 100;
                                // $descuento = $basePrice * $descuento;
                                // $basePrice = $basePrice - $descuento;
                            }

                            // aplicamos descuento por fecha si lo permite y si es estamos en una fecha en específica - ejemplo navidad
                            $discount = 0;
                            if($servicePlanData['apply_offers'] === true && !empty($servicePlanData['offers'])){
                                foreach ($servicePlanData['offers'] as $offer) {
                                    if(!empty($offer["from"]) && !empty($offer["until"])){
                                        $from = $offer["from"];
                                        $until = $offer["until"];
    //                                    {
    //                                        "from": "1/12",
    //                                        "until": "31/12",
    //                                        "discount": "4%",
    //                                        "description": "Descuento por festividades de diciembre"
    //                                    },
                                        $fecha1 = Carbon::now();
                                        $isDiscount = UtilsController::isWithinDayMonthRange($fecha1, $from, $until);
                                        //echo "La fecha {$fecha1->format('d-m-Y')} está entre el 1 y 31 de diciembre: " . ($isDiscount ? 'Sí' : 'No') . "\n"; // Sí
                                        if ($isDiscount){
                                            $discount = (int) $offer["discount"];
                                            $discount = $discount / 100;
                                            break;
                                        }
                                    }

                                }
                            }

                            $foundPlanInModel = true;
                            break;
                        }
                    }
                }

                if (!$foundPlanInModel) {
                    $servicesBreakdown[] = [
                        'service_id' => $selectedServiceInfo['id'],
                        'service_name' => $serviceModel->name, // Asumiendo que tu modelo Service tiene un atributo 'name'
                        'selected_plan_name' => $selectedServiceInfo['plan'],
                        'error' => 'Plan seleccionado no encontrado en los datos del servicio o precio no definido.',
                        'subtotal' => 0,
                        'currency' => $servicePlanData['currency'] ?? $currency,
                    ];
                    continue;
                }

                // Calcular multiplicador basado en el ciclo de facturación
                $billingCycleMultiplier = 1;
                switch ($selectedServiceInfo['billing_cycle']) {
                    case '3 months':
                        $billingCycleMultiplier = 3;
                        break;
                    case '6 months':
                        $billingCycleMultiplier = 6;
                        break;
                    case '1 year':
                        $billingCycleMultiplier = 12;
                        break;
                    // case '1 month': // Ya es 1 por defecto
                    // default:
                    //     $billingCycleMultiplier = 1;
                    //     break;
                }

                $subtotal = $basePrice * $billingCycleMultiplier;

                // aplicamos los descuentes
                $descuentoBase = 0;
                $total = $subtotal;
                $discount_percentage = 0;
                if(isset($discount) && isset($descuento)){
                    if($discount > 0 || $descuento > 0){
                        $descuento = $discount + $descuento;

                        // aplicamos el descuento
                        $descuentoBase = $subtotal * $descuento;
                        $total = $subtotal - $descuentoBase;
                    }
                    $discount_percentage = $descuento * 100;
                }

                $grandTotal += $total;

                $servicesBreakdown[] = [
                    'service_id' => $selectedServiceInfo['id'],
                    'service_name' => $serviceModel->name, // Asumiendo que tu modelo Service tiene un atributo 'name'
                    'selected_plan_name' => $selectedServiceInfo['plan'],
                    'base_price' => $basePrice,
                    'billing_cycle' => $selectedServiceInfo['billing_cycle'],
                    'multiplier' => $billingCycleMultiplier,
                    'subtotal' => round($subtotal, 2), // Redondear a 2 decimales
                    'currency' => $servicePlanData['currency'] ?? $currency,
                    'discount' => $descuentoBase,
                    'discount_percentage' => "{$discount_percentage}%",
                    'total' => round($total, 2), // Redondear a 2 decimales
                ];
            }

            // Sumar el costo de extras al total final
            $grandTotal += $extraCost;

            return response()->json([
                'data' => [
                    'services' => $servicesBreakdown,
                    'total' => round($grandTotal, 2),
                    'currency' => $currency,
                    'extra_cost' => round($extraCost, 2), // Opcional: devolver el costo de extras por separado
                ]
            ]);

            // $structuredServices
//            $services = [];
//            $total = 0;
//            foreach ($structuredServices as $service) {
//                $ser = Service::select('plan', 'name')->where(['id' => $service['id']])->get();
//                $currentService = null;
//                foreach ($structuredServices as $structuredService) {
//                    if($structuredService['id'] == $ser->id){
//                        $currentService = $structuredService;
//                    }
//                }
//                // $ser->subtotal = $ser->plan["plans"]["price"];
//                foreach ($ser->plan["plans"] as $plan) {
//                    if(!empty($currentService) && !empty($plan["name"]) && !empty($plan["price"])){
//                        if($plan["name"] == $currentService["plan"]){
//                            $price_per_month = (float) $plan["price"];
//                            $billing_cycle = $currentService["billing_cycle"]; // puede ser "1 month","3 months","6 months","1 year"
//                        }
//                    }
//
//                }
//                $services[] = $ser;
//
//            }
//            dd($services);
        });

    }
    public function getPlans(int $service)
    {
        return $this->exec(function () use ($service) {
            return Service::where(['id' => $service])->select(['plan', "created_at", "updated_at"])->first();
        });
    }
    public function update(ServiceRequest $request, Service $service)
    {
        return $this->parentUpdate($request, $service);
    }
    public function destroy(Request $request, Service $service)
    {
        return $this->parentDestroy($request, $service);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function destroyForceDelete(Request $request, int $service)
    {
        return $this->exec(function (){
            return $this->deleteForceDelete();
        }, ['request' => $request, 'row' => Service::withTrashed()->where(['id' => $service])->first()]);
    }
    public function recover(Request $request, int $service): JsonResponse
    {
        return $this->exec(function (){
            $this->row->restore();
            return $this->row;
        }, ['request' => $request, 'row' => Service::withTrashed()->where(['id' => $service])->first()]);
    }

    public function show($sid)
    {
        $service = tenancy()->central(function() use ($sid) {
            return Service::where(['id' => (string)$sid])->first();
        });
        return $this->parentShow($service);

    }

    public function listLogic()
    {
        $rows = $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            // $services = Service::where(["billing_cycle" => "monthly"])->get();
            $services = Service::where(["billing_cycle" => "1 mes"])->get();
            foreach ($services as $service) {
                $service->billing_cycle = "1 month";
                $service->update();
            }
            return Service::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });

        $deleted = Service::onlyTrashed()->get();
        $this->rows =  [
            'services' => $rows,
            "trashed_services" => $deleted,
        ];
        return $this->rows;
    }

    public function deleteForceDelete(): JsonResponse
    {
        if($this->row->subscriptions()->count() == 0){
            $this->row->forceDelete();
            return response()->json(["data" => "Servicio eliminado"]);
        }
        return response()->json(["data" => "El servicio tiene suscripciones activas o adjuntas, no se puede eliminar"], 500);
    }

    public function storeLogic()
    {
        DB::transaction(function (){
            $this->row = Service::create($this->request->validated());
        });
        return $this->row;
    }
}
