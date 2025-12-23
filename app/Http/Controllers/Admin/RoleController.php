<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Enums\Role as EnumsRole;
use App\Http\Requests\RoleRequest;
use App\Http\Resources\RoleResource;
use Exception;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class RoleController extends CrudAbstract
{
    protected array $roleArray = [
        EnumsRole::ADMIN, EnumsRole::WAITER, EnumsRole::CHEF, EnumsRole::BRANCH_MANAGER, EnumsRole::POS_OPERATOR, EnumsRole::STUFF
    ];
    protected array $exceptFilter = [
        'excepts'
    ];

    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:settings'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }


    public function show(Role $branch)
    {
        return $this->parentShow($branch);
    }

    public function store(RoleRequest $request)
    {
        return $this->parentStore($request);
    }


    public function update(RoleRequest $request, Role $role)
    {
        return $this->parentUpdate($request, $role);
    }

    public function destroy(Role $role)
    {
        return $this->parentDestroy(null, $role);
    }

    public function deleteLogic()
    {
        return $this->tryCatch(function (){
            $role = $this->row;
            if (!in_array($role->id, $this->roleArray)) {
                DB::transaction(function () use ($role) {
                    // 1. Eliminar asignaciones de este rol a los usuarios/modelos.
                    // Tabla: model_has_roles
                    DB::table('model_has_roles')->where('role_id', $role->id)->delete();

                    // 2. Eliminar los permisos asociados directamente a este rol.
                    // Tabla: role_has_permissions
                    DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

                    // 3. Finalmente, eliminar el rol de la tabla principal de roles.
                    // Tabla: roles
                    DB::table('roles')->where('id', $role->id)->delete();
                });
                //$role->delete();
            } else {
                throw new Exception("This role not deletable", 422);
            }
        });


    }

    public function listLogic()
    {
        return $this->tryCatch(function (){
            $request = $this->request;
            $requests    = $request->all();
            $method      = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType   = $request->get('order_type') ?? 'asc';
            $roles = new Role(['guard_name'=>'Tenant']);
            return $roles->withCount('users')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('id', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
        return $this->tryCatch(function (){
            $request = $this->request;
            $roles = new Role();
            return $roles->create($request->validated() + ['guard_name' => 'sanctum']);
        },500,true);
    }

    public function resources()
    {
        return RoleResource::collection($this->rows);
    }

    public function resource()
    {
        return new RoleResource($this->row);
    }
}
