<?php

namespace App\Services;

use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\TenantUser;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;


class UserService
{
    public array $userFilter = ['name', 'email', 'balance', 'phone', 'branch_id'];
    public array $roleFilter = ['role_id'];


    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            return TenantUser::with('addresses', 'roles')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->roleFilter)) {
                        $query->whereHas('roles', function ($query) use ($request, $key) {
                            $query->where('id', '=', $request);
                        });
                    }
                    if (in_array($key, $this->userFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
