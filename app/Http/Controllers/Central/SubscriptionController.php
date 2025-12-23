<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Http\Requests\Central\CreateDemoSubscriptionRequest;
use App\Http\Requests\Central\CreateSubscriptionRequest;
use App\Http\Requests\Central\CreateTrialSubscriptionRequest;
use App\Http\Requests\Central\ReactivateSubscriptionRequest;
use App\Http\Requests\Central\SuspendSubscriptionRequest;
use App\Http\Requests\PaginateRequest;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Services\Central\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        parent::__construct();
        $this->subscriptionService = $subscriptionService;
    }

    public function createDemoSubscription(CreateDemoSubscriptionRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            return $this->subscriptionService->createSubscription($request->validated(), true, false);
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function createTrialSubscription(CreateTrialSubscriptionRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            return $this->subscriptionService->createSubscription($request->validated(), false, true);
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function createSubscription(CreateSubscriptionRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            $service = Service::where("name", "Gestión de restaurantes")->first();
            $payment_method = PaymentMethod::where('provider', $request->input("payment_method_name", "direct_debit"))->first();
            $request->payment_method_id = $payment_method->id;
            $request->service_id = $service->id;

            return $this->subscriptionService->createSubscription($request->validated());
        });

        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function suspendSubscription(SuspendSubscriptionRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            $validated = $request->validated();
            $userId = $validated['user_id'] ?? 1;
            return $this->subscriptionService->suspendSubscription($validated['company_id'], $validated['service_id'], $userId);
        });

        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function reactivateSubscription(ReactivateSubscriptionRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            $validated = $request->validated();
            $userId = $validated['user_id'] ?? 1;
            return $this->subscriptionService->reactivateSubscription($validated['company_id'], $validated['service_id'], $userId);
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function getSubscriptionsByCompany(string $companyId): JsonResponse
    {
        $result = tenancy()->central(function () use ($companyId) {
            return $this->subscriptionService->getSubscriptionsByCompany($companyId);
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function getCompaniesWithSubscriptions(PaginateRequest $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            return $this->subscriptionService->getCompaniesWithSubscriptions($request);
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function getCompaniesWithoutSubscriptions(): JsonResponse
    {
        $result = tenancy()->central(function (){
            return $this->subscriptionService->getCompaniesWithoutSubscriptions();
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }

    public function checkSubscription(Request $request): JsonResponse
    {
        $result = tenancy()->central(function () use ($request) {
            return $this->subscriptionService->checkSubscription($request->all());
        });
        return response()->json($result['data'] ?? ['error' => $result['error']], $result['status']);
    }
}
