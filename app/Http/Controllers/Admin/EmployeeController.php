<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Ask;
use App\Enums\UserAdminTenant;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SettingController;
use Exception;
use App\Models\TenantUser;
use Illuminate\Support\Str;
use App\Exports\EmployeeExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Resources\OrderResource;
use App\Http\Requests\EmployeeRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\EmployeeResource;
use App\Http\Requests\ChangeImageRequest;
use App\Http\Requests\UserChangePasswordRequest;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use App\Enums\Role as EnumRole;

/**
 * Controlador para la gestión de empleados en el panel de administración.
 *
 * Este controlador hereda de CrudAbstract y proporciona métodos para
 * listar, crear, actualizar, mostrar y eliminar empleados.
 *
 * @package App\Http\Controllers\Admin
 */
class EmployeeController extends CrudAbstract
{

    /**
     * Constructor de la clase.
     *
     * Define los middlewares para los diferentes métodos del controlador.
     *
     * @access public
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:employees'])->only('index', 'export', 'changePassword', 'changeImage', 'myOrder');
//        $this->middleware(['permission:employees_create'])->only('store');
//        $this->middleware(['permission:employees_edit'])->only('update');
//        $this->middleware(['permission:employees_delete'])->only('destroy');
//        $this->middleware(['permission:employees_show'])->only('show');
    }

    /**
     * Lista los empleados paginados.
     *
     * Este método recibe una petición de paginación y retorna una colección
     * de recursos de empleados paginados.
     *
     * @param PaginateRequest $request Petición de paginación.
     * @access public
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }

    /**
     * Crea un nuevo empleado.
     *
     * Este método recibe una petición de creación de empleado y retorna
     * el empleado creado.
     *
     * @param EmployeeRequest $request Petición de creación de empleado.
     * @access public
     * @return mixed
     */
    public function store(EmployeeRequest $request)
    {
        return $this->parentStore($request);
    }

    /**
     * Actualiza un empleado existente.
     *
     * Este método recibe una petición de actualización de empleado y retorna
     * el empleado actualizado.
     *
     * @param EmployeeRequest $request Petición de actualización de empleado.
     * @param TenantUser $employee Empleado a actualizar.
     * @access public
     * @return mixed
     */
    public function update(EmployeeRequest $request, TenantUser $employee)
    {
        return $this->parentUpdate($request, $employee);
    }

    /**
     * Elimina un empleado.
     *
     * Este método recibe un empleado y lo elimina.
     *
     * @param TenantUser $employee Empleado a eliminar.
     * @access public
     * @return mixed
     */
    public function destroy(TenantUser $employee)
    {
        return $this->parentDestroy(null, $employee);
    }

    /**
     * Muestra la información de un empleado específico.
     *
     * Este método recibe un empleado y retorna su información.
     *
     * @param TenantUser $employee Empleado a mostrar.
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function show(TenantUser $employee)
    {
        return $this->exec(function (){
            if (!in_array(optional($this->row->roles[0])->id, $this->blockRoles)) {
                return $this->row;
            } else {
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
        }, ['row' => $employee]);
    }

    /**
     * Exporta la lista de empleados a un archivo Excel.
     *
     * Este método recibe una petición de paginación y retorna un archivo
     * Excel con la lista de empleados.
     *
     * @param PaginateRequest $request Petición de paginación.
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function export(PaginateRequest $request)
    {
        return $this->exec(function () use ($request) {
            return Excel::download(new EmployeeExport($this, $request), 'Employee.xlsx');
        });
    }

    /**
     * Cambia la contraseña de un empleado.
     *
     * Este método recibe una petición de cambio de contraseña y un empleado,
     * cambia la contraseña del empleado y retorna el empleado actualizado.
     *
     * @param UserChangePasswordRequest $request Petición de cambio de contraseña.
     * @param TenantUser $employee Empleado a actualizar.
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function changePassword(UserChangePasswordRequest $request, TenantUser $employee)
    {
        return $this->exec(function (){
            if (!in_array(optional($this->row->roles[0])->id, $this->blockRoles)) {
                $this->row->password = Hash::make($this->request->password);
                $this->row->save();
                return $this->row;
            } else {
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
        }, ['row' => $employee, 'request' => $request]);
    }

    /**
     * Cambia la imagen de un empleado.
     *
     * Este método recibe una petición de cambio de imagen y un empleado,
     * cambia la imagen del empleado y retorna el empleado actualizado.
     *
     * @param ChangeImageRequest $request Petición de cambio de imagen.
     * @param TenantUser $employee Empleado a actualizar.
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function changeImage(ChangeImageRequest $request, TenantUser $employee)
    {
        return $this->exec(function (){
            if (!in_array(optional($this->row->roles[0])->id, $this->blockRoles)) {
                $this->upload(TenantUser::class, 'image', $this->row->id);
                return $this->row;
            } else {
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
        }, ['request' => $request, 'row' => $employee]);
    }

    /**
     * Obtiene las órdenes de un empleado.
     *
     * Este método recibe una petición de paginación y un empleado,
     * retorna una colección de recursos de órdenes del empleado paginadas.
     *
     * @param PaginateRequest $request Petición de paginación.
     * @param TenantUser $employee Empleado del cual se obtienen las órdenes.
     * @access public
     * @return \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
     */
    public function myOrder(PaginateRequest $request, TenantUser $employee)
    {
        $this->controller->request = $request;
        return $this->tryCatch(function () use ($employee) {
            return OrderResource::collection($this->controller->listUserLogic($employee));
        });
    }


    /**
     * Obtiene los empleados por rol.
     *
     * Este método recibe un id de rol y una petición de paginación,
     * retorna una colección de empleados que tienen el rol especificado.
     *
     * @param int $roleId Id del rol.
     * @param PaginateRequest $request Petición de paginación.
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function getEmployeesByRole($roleId, PaginateRequest $request)
    {
        $branchId = $request->get('branch_id');

        return $this->tryCatch(function () use ($roleId, $branchId) {
            $query = TenantUser::select('id', 'name')->whereHas('roles', function ($query) use ($roleId) {
                $query->where('id', $roleId);
            });



            return $query->get()->makeHidden('roles');
        });
    }

    /**
     * @var array Filtros para roles.
     * @access public
     */
    public $roleFilter = ['role_id'];
    /**
     * @var array Filtros para usuarios.
     * @access public
     */
    public $userFilter = ['name', 'email', 'username', 'phone'];
    // public $blockRoles = [EnumRole::ADMIN, EnumRole::CUSTOMER, EnumRole::SUPERADMIN] ; //EnumRole::WAITER, EnumRole::CHEF,
    /**
     * @var array Roles bloqueados.
     * @access public
     */
    public $blockRoles = []; //EnumRole::WAITER, EnumRole::CHEF,

    /**
     * Lógica para listar empleados.
     *
     * Este método retorna una función anónima que recibe los parámetros
     * de ordenamiento, paginación y filtros, y retorna una colección
     * de empleados paginados y filtrados.
     *
     * @access public
     * @return mixed
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return TenantUser::with('addresses', 'roles', 'branches')->where(
                function ($query) use ($requests) {
                    $query->whereHas('roles', function ($query) {
                        //Por ahora, vamos a filtrar el super admin por su email
                        // $query->where('id', '!=', EnumRole::ADMIN);
//                        $query->where('id', '!=', EnumRole::CUSTOMER);
                        //$query->where('id', '!=', EnumRole::WAITER);
                        //$query->where('id', '!=', EnumRole::CHEF);
//                        $query->where('id', '!=', EnumRole::SUPERADMIN);


                        // $query>get();

                    })->where('email', '!=', UserAdminTenant::EMAIL);
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->roleFilter)) {
                            $query->whereHas('roles', function ($query) use ($request, $key) {
                                $query->where('id', '=', $request);
                            });
                        }
                        // Manejar status de forma especial
                        elseif ($key === 'status') {
                            // Convertir enum numérico a string
                            $statusString = $request == 5 ? 'ACTIVE' : 'INACTIVE';
                            $query->where('status', $statusString);
                        }
                        // Manejar branch_id de forma especial
                        elseif ($key === 'branch_id') {
                            if ($request != 0) {
                                $query->whereHas('branches', function ($query) use ($request) {
                                    $query->where('branch_id', $request);
                                });
                            }
                        } elseif (in_array($key, $this->userFilter)) {
                            $query->where($key, 'ILIKE', '%' . $request . '%');
                        }
                    }
                }
            )->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    /**
     * Lógica para crear un nuevo empleado.
     *
     * Este método retorna una función anónima que recibe una petición
     * de creación de empleado, crea el empleado y lo retorna.
     *
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
        return $this->tryCatch(function (){
            if (in_array($this->request->role_id, $this->blockRoles)){
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
            $request = $this->request->validated();

            // dd($request);
            DB::transaction(function () use ($request) {
                $this->row = TenantUser::create([
                    'name'              => $request['name'],
                    'email'             => $request['email'],
                    'phone'             => $request['phone'] ?? null,
                    'username'          => $this->username($request['email']),
                    'password'          => bcrypt($request['password']),
                    // 'branch_id'         => $request['branch_id'],
                    //si el frontend me da 5, el estatus es activo, si me da cualquier otro, el valor es inactivo, este codigo se puede cambiar
                    //si modificamos el campo status en la bd y ponemos un boolean, pues solo manejamos 2 estados para esto
                    'status'            => $request['status'] == 5 ? 'ACTIVE' : 'INACTIVE',
                    'email_verified_at' => now(),
                    'country_code'      => $request['country_code'] ?? null,
                    'is_guest'          => Ask::NO,
                ]);

                $this->row->assignRole($request['role_id']);

                $branchId = $this->request->branch_id;
                if (!$branchId) {
                    $firstBranch = \App\Models\Branch::first();
                    if (!$firstBranch) {
                        // Es mejor lanzar una excepción si no hay sucursales, ya que es una dependencia.
                        throw new Exception('No branches found. Cannot assign employee to a branch.', 422);
                    }
                    $branchId = $firstBranch->id;
                }
                // Al usar attach para una tabla pivote con PK de UUID, debemos generar el UUID manualmente.
                // La clave del array es el ID a adjuntar, y el valor es un array con los datos extra de la tabla pivote.
                $this->row->branches()->attach([$branchId => ['id' => Str::uuid()]]);

                $get = SettingController::get("user.".$this->row->id, 'branch_id');
                if (empty($get)){
                    SettingController::set("user.".$this->row->id, 'branch_id', $branchId);
                }




            });
            return $this->row;
        },500,true);
    }

    /**
     * Lógica para actualizar un empleado existente.
     *
     * Este método retorna una función anónima que recibe una petición
     * de actualización de empleado y el empleado a actualizar, actualiza
     * el empleado y lo retorna.
     *
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function updateLogic()
    {
        return $this->tryCatch(function (){
            $request = $this->request->validated();
            if (!in_array($request['role_id'], $this->blockRoles) && !in_array(
                optional($this->row->roles[0])->id,
                $this->blockRoles
            )) {
                DB::transaction(function () use ($request) {
                    $this->row->name         = $request['name'];
                    $this->row->email        = $request['email'];
                    $this->row->phone        = !empty($request['phone']) ? $request['phone'] : null;
                    $this->row->status       = $request['status'] == 5 ? 'ACTIVE' : 'INACTIVE';

                    // Solo actualizar country_code si hay teléfono
                    if (!empty($request['phone'])) {
                        $this->row->country_code = $request['country_code'] ?? null;
                    } else {
                        $this->row->country_code = null;
                    }

                    if (!empty($request['password'])) {
                        $this->row->password = Hash::make($request['password']);
                    }

                    $this->row->save();

                    if ($this->request->has('branch_id') && !empty($this->request->branch_id)) {
                        // sync() con UUID en tabla pivote requiere formato especial
                        $this->row->branches()->sync([
                            $this->request->branch_id => ['id' => \Illuminate\Support\Str::uuid()]
                        ]);
                    }
                });

                // Sincronizar roles
                $this->row->syncRoles($request['role_id']);
                return $this->row;
            } else {
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
        }, 500,true);
    }

    /**
     * Lógica para eliminar un empleado.
     *
     * Este método retorna una función anónima que recibe el empleado
     * a eliminar, elimina el empleado.
     *
     * @access public
     * @return mixed
     * @throws HttpExceptionInterface
     */
    public function deleteLogic()
    {
        return $this->tryCatch(function (){
            // Verificar si el empleado tiene el rol Admin
            if (optional($this->row->roles[0])->id == EnumRole::ADMIN) {
                throw new Exception(trans('all.message.cannot_delete_admin'), 422);
            }

            if (!in_array(optional($this->row->roles[0])->id, $this->blockRoles)) {
                if ($this->row->hasRole(optional($this->row->roles[0])->id)) {
                    DB::transaction(function (){
                        $this->row->addresses()->delete();
                        $this->row->delete();
                    });
                } else {
                    throw new Exception(trans('all.message.permission_denied'), 422);
                }
            } else {
                throw new Exception(trans('all.message.permission_denied'), 422);
            }
        }, 500, true);
    }

    /**
     * Genera un nombre de usuario único a partir del email.
     *
     * Este método recibe un email y retorna un nombre de usuario único.
     *
     * @param string $email Email del usuario.
     * @access private
     * @return string
     */
    private function username($email): string
    {
        $emails = explode('@', $email);
        return $emails[0] . mt_rand();
    }

    /**
     * Retorna una colección de recursos de empleados.
     *
     * Este método retorna una colección de recursos de empleados.
     *
     * @access public
     * @return mixed
     */
    public function resources()
    {
        return EmployeeResource::collection($this->rows);
    }

    /**
     * Retorna un recurso de empleado.
     *
     * Este método retorna un recurso de empleado.
     *
     * @access public
     * @return mixed
     */
    public function resource()
    {
        return new EmployeeResource($this->row);
    }
}
