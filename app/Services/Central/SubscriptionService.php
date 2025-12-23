<?php

namespace App\Services\Central;

use App\Http\Controllers\UtilsController;
use App\Http\Requests\PaginateRequest;
use App\Models\ClientSubscription;
use App\Models\Company;
use App\Models\CoreCompany;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionService
{
    public function createSubscription(array $data, bool $isDemo = false, bool $isTrial = false)
    {
//        if ($this->subscriptionExists($data['company_id'], $data['service_id'])) {
//            return ['error' => 'La suscripción ya existe', 'status' => 422];
//        }

        $subscriptionData = [
            'company_id' => $data['company_id'],
            'service_id' => $data['service_id'],
            'suspended_by' => $data['user_id'],
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'is_demo' => $isDemo,
            'is_trial' => $isTrial,
        ];

        if ($isDemo) {
            $subscriptionData['plan'] = 'Demo';
            $subscriptionData['ends_at'] = null;
            $subscriptionData['data'] = json_encode([]);
        } elseif ($isTrial) {
            $subscriptionData['plan'] = 'Trial';
            $subscriptionData['ends_at'] = Carbon::now()->addDays($data['interval_days']);
            $subscriptionData['data'] = json_encode([]);
        } else {
            $subscriptionData['plan'] = $data['plan_name'];
            $subscriptionData['data'] = json_encode($data['data']);
            $subscriptionData['payment_method_id'] = $data['payment_method_id'] ?? null;
            $subscriptionData['ends_at'] = Carbon::now()->addDays($data['interval_days']);
        }

        $subscription = ClientSubscription::where(['company_id' => $data['company_id'], 'service_id' => $data['service_id']])->first();
        if($subscription == null){
            $subscription = ClientSubscription::create($subscriptionData);
        }else{
            $subscription->update($subscriptionData);
        }

        return ['data' => $subscription, 'status' => 201];
    }

    public function suspendSubscription($companyId, $serviceId, $userId)
    {
        $subscription = $this->findSubscription($companyId, $serviceId);

        if (!$subscription) {
            return ['error' => 'No se encontró una suscripción para este tenant.', 'status' => 404];
        }

        $subscription->update([
            'status' => 'suspended',
            'suspended_by' => $userId,
            'suspended_at' => Carbon::now(),
        ]);

        return ['data' => $subscription, 'status' => 200];
    }

    public function reactivateSubscription($companyId, $serviceId, $userId)
    {
        $subscription = $this->findSubscription($companyId, $serviceId, 'suspended');

        if (!$subscription) {
            return ['error' => 'No se encontró una suscripción suspendida para este tenant.', 'status' => 404];
        }

        $subscription->update([
            'status' => 'active',
            'suspended_by' => $userId,
            'suspended_at' => null,
        ]);

        return ['data' => $subscription, 'status' => 200];
    }

    public function getSubscriptionsByCompany($companyId)
    {
        $subscriptions = ClientSubscription::where('company_id', $companyId)->get();

        if ($subscriptions->isEmpty()) {
            return ['error' => 'No se encontraron suscripciones para esta compañía.', 'status' => 404];
        }

        return ['data' => $subscriptions, 'status' => 200];
    }

    public array $filter = [
        "name",
    ];

    public function getCompaniesWithSubscriptions(PaginateRequest $request)
    {
        [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

//        return BusinessDay::where(function ($query) use ($requests) {
//                foreach ($requests as $key => $request) {
//                    if (in_array($key, $this->filter)) {
//                        $query->where($key, 'like', '%' . $request . '%');
//                    }
//                }
//            })->orderBy($orderColumn, $orderType)->$method(
//                $methodValue
//            );
        $companies = CoreCompany::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->with("subscriptions")->whereHas('subscriptions')->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );

        return ['data' => $companies, 'status' => 200];
    }

    public function getCompaniesWithoutSubscriptions()
    {
        $companies = CoreCompany::whereDoesntHave('subscriptions')->get(['id', 'name']);

        return ['data' => $companies, 'status' => 200];
    }

    public bool $_checkSubscription = false;
    public function checkSubscription(array $data): array
    {
        $subscription = $this->findSubscription($data['company_id'], $data['service_id']);
        $this->_checkSubscription = !($subscription == null || $subscription->is_demo) && !Carbon::parse($subscription->ends_at)->isPast();
        if (!$subscription) {
            return ['error' => 'No se encontró una suscripción para este tenant.', 'status' => 404];
        }

        if(!$subscription->is_demo){
            if ($subscription->status !== 'active') {
                $this->_checkSubscription = false;
                return ['error' => 'La suscripción no está activa.', 'status' => 403];
            }

            if ($subscription->ends_at && !$this->_checkSubscription) {
                return ['error' => 'La suscripción ha vencido.', 'status' => 403];
            }
        }

        $this->_checkSubscription = true;
        return ['data' => ['message' => 'La suscripción está activa.'], 'status' => 200];
    }

    private function subscriptionExists($companyId, $serviceId): bool
    {
        return ClientSubscription::where(['company_id' => $companyId, 'service_id' => $serviceId])->exists();
    }

    private function findSubscription($companyId, $serviceId, $status = null)
    {
        $query = ClientSubscription::where(['company_id' => $companyId, 'service_id' => $serviceId]);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->first();
    }
}
