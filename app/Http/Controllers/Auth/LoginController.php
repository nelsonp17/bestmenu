<?php

namespace App\Http\Controllers\Auth;


use App\Enums\Status;
use App\Http\Controllers\Admin\DefaultAccessController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SettingController;
use App\Http\Resources\MenuResource;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\UserResource;
use App\Libraries\AppLibrary;
//use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\ThemeSetting;
//use App\Services\DefaultAccessService;
use App\Services\MenuService;
use App\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Models\Domain;

class LoginController extends Controller
{
    public string $token;
//    public DefaultAccessService $defaultAccessService;
    public DefaultAccessController $defaultAccessController;
    public PermissionService $permissionService;
    public MenuService $menuService;

    public function __construct(
        MenuService $menuService,
        PermissionService $permissionService,
//        DefaultAccessService $defaultAccessService
        DefaultAccessController $defaultAccessController
    ) {
        parent::__construct();
        $this->menuService          = $menuService;
        $this->permissionService    = $permissionService;
        $this->defaultAccessController = $defaultAccessController;
//        $this->defaultAccessService = $defaultAccessService;
    }

    public function access(Request $request)
    {
        $token = $request->get("token");
        if (!$token) {
            return redirect('/404');
        }
        $key = "login_token:".$token;
        $dataJson = Redis::get($key);
        if (!$dataJson) {
            return redirect('/404');
        }
        $data = json_decode($dataJson, true);
        $user = TenantUser::find($data['user_id']);

        if($user){
            #Nos logueamos con el usuario del tenant
            if(!Auth::guard("Tenant")->loginUsingId($user->id)){
                 return redirect('/404');
            }
        }


        #obtenemos el branch id dentro del tenant
//        $branchId = Auth::guard('Tenant')->user()->branch_id;
        #tenemos que ejecutar esto dentro de un tenant run
        #necesito el dominio, busco el tenant con dicho dominio
//        $dominio = $request->input('domain', $request->getHost());
//        $tenant = Domain::where('domain',$dominio)->first()->tenant;
//        if ($branchId == 0) {
//            if($tenant instanceof TenantWithDatabase){
//                #ejecutamos el query dentro de la base de datos del tenant
//                $branchId = SettingController::get('site', 'site_default_branch');
//            }
//        }
//        $this->defaultAccessService->storeOrUpdate(['branch_id' => $branchId]);

        $branchId = $this->defaultAccessController->getBranchId($user->id);
        $newRequest = new Request(['branch_id' => $branchId]);
        $this->defaultAccessController->request = $newRequest;
        $this->defaultAccessController->storeLogic();
        $this->token = $user->createToken('auth_token')->plainTextToken;

        if (!isset($user->roles[0])) {
            return redirect('/404');
        }

        $permission        = PermissionResource::collection($this->permissionService->permission($user->roles[0]));
        $defaultPermission = AppLibrary::defaultPermission($permission);

        $access = [
            'message'           => trans('all.message.login_success'),
            'token'             => $this->token,
            'branch_id'         => $user->branch_id,
            'user'              => new UserResource($user),
            'menu'              => MenuResource::collection(collect($this->menuService->menu($user->roles[0]))),
            'permission'        => $permission,
            'defaultPermission' => $defaultPermission,
        ];
        $themeFavicon = ThemeSetting::where(['key' => 'theme_favicon_logo'])->first();
        //Se crea usuario en la base de datos del tenant actual

        $title = \App\Http\Controllers\SettingController::get('company_current', 'company')['name'];
        $favIcon = $themeFavicon->faviconLogo;
        return view('tenant_access', ['favicon' => $favIcon, 'title' => $title, 'access' => $access]);
    }

    /**
     * @throws \Exception
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            return new JsonResponse([
                'errors' => $validator->errors()
            ], 422);
        }


        $request->merge(['status' => 'ACTIVE']);

        #Nos logueamos con el usuario del tenant
        if (!Auth::guard('Tenant')->attempt($request->only('email', 'password', 'status'))) {
            return new JsonResponse([
                'errors' => ['validation' => trans('all.message.credentials_invalid')]
            ], 400);
        }
        #obtenemos el branch id dentro del tenan
        //$branchId = SettingController::get('site', 'site_default_branch');
//        $this->defaultAccessService->storeOrUpdate(['branch_id' => $branchId]);


        $user = TenantUser::where('email', $request['email'])->first();

        $branchId = $this->defaultAccessController->getBranchId($user->id);
        $newRequest = new Request(['branch_id' => $branchId]);
        $this->defaultAccessController->request = $newRequest;
        $this->defaultAccessController->storeLogic();
        $this->token = $user->createToken('auth_token')->plainTextToken;

        if (!isset($user->roles[0])) {
            return new JsonResponse([
                'errors' => ['validation' => trans('all.message.role_exist')]
            ], 400);
        }

        // Verificar si el rol tiene permisos asignados
        $role = $user->roles[0];
        if ($role->permissions->isEmpty()) {
            return new JsonResponse([
                'errors' => ['validation' => 'Tu rol no tiene permisos asignados. Contacta al administrador.']
            ], 403);
        }

        $permission        = PermissionResource::collection($this->permissionService->permission($user->roles[0]));
        $defaultPermission = AppLibrary::defaultPermission($permission);

        return new JsonResponse([
            'message'           => trans('all.message.login_success'),
            'token'             => $this->token,
            'branch_id'         => $branchId,
            'user'              => new UserResource($user),
            'menu'              => MenuResource::collection(collect($this->menuService->menu($user->roles[0]))),
            'permission'        => $permission,
            'defaultPermission' => $defaultPermission,
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return new JsonResponse([
            'message' => trans('all.message.logout_success')
        ], 200);
    }
}
