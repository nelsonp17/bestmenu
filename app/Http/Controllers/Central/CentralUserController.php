<?php

namespace App\Http\Controllers\Central;

use App\Enums\EmailData;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\CentralUserRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\SimpleUserResource;
use App\Models\CentralUser;
use App\Services\EmailMicroservice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CentralUserController extends CrudAbstract
{

    public array $filter = [
        'name', 'email', 'phone', 'status'
    ];
    public array $roleFilter = ['role_id'];

    public function index(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () {
            $this->listLogic();
            return SimpleUserResource::collection($this->rows);
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function sendEmailCheckAccount(Request $request): void
    {
        if ($this->request == null){
            $this->request = $request;
        }

        $this->tryCatch(function (){
            // enviar email de confirmación de correo electronico
            $controller = new SendEmailController(new EmailMicroservice());
            $this->request->merge(['subject'=> "Confirmación de correo electrónico"]);
            $controller->checkEmailSuperadmin($this->request);
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function store(CentralUserRequest $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () {
            $this->storeLogic();
            $this->sendEmailCheckAccount($this->request);

            return new SimpleUserResource($this->row);
        });
    }

    // /**
    //  * @throws Exception
    //  */
    // public function show(TenantUser $user): TenantUser
    // {
    //     try {
    //         if (!in_array(EnumRole::CUSTOMER, $this->blockRoles)) {
    //             return $user;
    //         } else {
    //             throw new Exception(trans('all.message.permission_denied'), 422);
    //         }
    //     } catch (Exception $exception) {
    //         Log::info($exception->getMessage());
    //         throw new Exception($exception->getMessage(), 422);
    //     }
    // }
    /**
     * @throws HttpExceptionInterface
     */
    public function destroy($id)
    {
        $row = CentralUser::find($id);
        $first = CentralUser::orderBy('created_at', 'asc')->first();
        $this->row = $row;

        if($row->id==$first->id){
            return response(['message'=>'No puede borrar el usuario principal'],422);
        }
        return $this->parentDestroy(null, $row);
    }

    public function update(CentralUserRequest $request, int $id)
    {
        return $this->parentUpdate($request, CentralUser::find($id));
    }


    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($this->request);

            $rows = CentralUser::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->roleFilter)) {
                        $query->whereHas('roles', function ($query) use ($request) {
                            $query->where('id', '=', $request);
                        });
                    }
                    if (in_array($key, $this->row)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })
            ->where('id', '!=', Auth::id())
            ->orderBy($orderColumn, $orderType)
            ->$method($methodValue);

            $this->rows = $rows;
            return $this->rows;
        });

    }

    public function deleteLogic(): void
    {
        DB::transaction(function () {
            // $this->row->delete();
            $this->row->forceDelete();
        });
    }

    public function storeLogic()
    {
        DB::transaction(function () {
            $this->request->validated();
            $this->row = CentralUser::create([
                'name'              => $this->request->name,
                'email'             => $this->request->email,
                'username'          => $this->request->username,
                'dni'               => $this->request->dni,
                'password'          => bcrypt($this->request->password),
                'phone'          => $this->request->phone,
                'country_code'      => $this->request->country_code,
                'email_verified_at' => now()
            ]);
        });
        return $this->row;

    }

    public function updateLogic(): array
    {
        $this->row->update($this->request->validated());
        return $this->row;
    }
}
