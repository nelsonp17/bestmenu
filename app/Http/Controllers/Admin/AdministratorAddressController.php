<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use Exception;
use App\Models\TenantUser;
use App\Models\Address;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\AddressResource;
use App\Http\Requests\AdministratorAddressRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

/**
 * Controlador para gestionar las direcciones de los administradores.
 *
 * Este controlador hereda de CrudAbstract y proporciona métodos para realizar operaciones CRUD
 * (Crear, Leer, Actualizar, Eliminar) en las direcciones asociadas a un administrador.
 */
class AdministratorAddressController extends CrudAbstract
{

    /**
     * @var TenantUser Instancia del usuario inquilino.
     */
    public $user;

    /**
     * @var array $filter Lista de filtros permitidos para la búsqueda de direcciones.
     */
    public array $filter = [
        'label',
        'address',
        'apartment',
        'latitude',
        'longitude',
        'population',
        'postal_code',
        'province'
    ];

    /**
     * Constructor de la clase.
     *
     * Define los middlewares aplicables a las diferentes acciones del controlador.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:administrators_show'])->only('index', 'store', 'update', 'destroy', 'show');
    }

    /**
     * Lista las direcciones asociadas a un administrador.
     *
     * Este método permite obtener un listado paginado de las direcciones
     * asociadas a un administrador específico.
     *
     * @param PaginateRequest $request Petición de paginación.
     * @param TenantUser $administrator Administrador del cual se obtendrán las direcciones.
     * @return mixed
     */
    public function index(PaginateRequest $request, TenantUser $administrator)
    {
        return $this->parentIndex($request, $administrator);
    }

    /**
     * Crea una nueva dirección para un administrador.
     *
     * Este método permite crear una nueva dirección asociada a un administrador
     * específico.
     *
     * @param AdministratorAddressRequest $request Petición con los datos de la dirección a crear.
     * @param TenantUser $administrator Administrador al cual se asociará la dirección.
     * @return mixed
     */
    public function store(AdministratorAddressRequest $request, TenantUser $administrator)
    {
        $this->user = $administrator;
        return $this->parentStore($request);


    }

    /**
     * Actualiza una dirección existente de un administrador.
     *
     * Este método permite actualizar los datos de una dirección existente
     * asociada a un administrador específico.
     *
     * @param AdministratorAddressRequest $request Petición con los datos de la dirección a actualizar.
     * @param TenantUser $administrator Administrador asociado a la dirección.
     * @param Address $address Dirección a ser actualizada.
     * @return mixed
     */
    public function update(AdministratorAddressRequest $request, TenantUser $administrator, Address $address)
    {
        $this->user = $administrator;
        return $this->parentUpdate($request, $address);
    }

    /**
     * Elimina una dirección de un administrador.
     *
     * Este método permite eliminar una dirección asociada a un administrador
     * específico.
     *
     * @param TenantUser $administrator Administrador asociado a la dirección.
     * @param Address $address Dirección a ser eliminada.
     * @param Request $request Petición HTTP.
     * @return mixed
     */
    public function destroy(TenantUser $administrator, Address $address, Request $request)
    {
        $this->user = $administrator;
        return $this->parentDestroy($request, $address);
    }

    /**
     * Muestra los detalles de una dirección específica de un administrador.
     *
     * Este método permite mostrar los detalles de una dirección específica
     * asociada a un administrador.
     *
     * @param TenantUser $administrator Administrador asociado a la dirección.
     * @param Address $address Dirección de la cual se mostrarán los detalles.
     * @return mixed
     */
    public function show(TenantUser $administrator, Address $address)
    {
        $this->user = $administrator;
        return $this->parentShow($address);
    }

    /**
     * Devuelve una colección de recursos de direcciones.
     *
     * Este método permite transformar una colección de modelos de Address
     * en una colección de recursos de AddressResource.
     *
     * @return mixed
     */
    public function resources()
    {
        return AddressResource::collection($this->rows);
    }

    /**
     * Devuelve un recurso de dirección.
     *
     * Este método permite transformar un modelo de Address en un recurso de
     * AddressResource.
     *
     * @return mixed
     */
    public function resource()
    {
        return new AddressResource($this->row);
    }

    /**
     * Lógica para la actualización de una dirección.
     *
     * Este método contiene la lógica necesaria para actualizar una dirección
     * verificando que el usuario actual sea el propietario de la dirección.
     *
     * @throws Exception Si el usuario no coincide con el propietario de la dirección.
     * @return mixed
     */
    public function updateLogic()
    {
        if ($this->user->id == $this->row->user_id) {
            return tap($this->row)->update($this->request->validated());
        } else {
            Log::error(trans('all.user_match'));
            throw new Exception(trans('all.user_match'), 422);
        }
    }

    /**
     * Lógica para listar las direcciones de un administrador.
     *
     * Este método contiene la lógica necesaria para obtener un listado
     * paginado de las direcciones asociadas a un administrador, permitiendo
     * filtrar los resultados por diferentes criterios.
     *
     * @return mixed
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Address::where('user_id', $this->user->id)->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    /**
     * Lógica para la eliminación de una dirección.
     *
     * Este método contiene la lógica necesaria para eliminar una dirección
     * verificando que el usuario actual sea el propietario de la dirección.
     *
     * @throws Exception Si el usuario no coincide con el propietario de la dirección.
     * @return mixed
     */
    public function deleteLogic()
    {
        if ($this->user->id == $this->row->user_id) {
            $this->row->delete();
        } else {
            Log::error(trans('all.user_match'));
            throw new Exception(trans('all.user_match'), 422);
        }
    }

    /**
     * Lógica para la creación de una dirección.
     *
     * Este método contiene la lógica necesaria para crear una nueva dirección
     * asociada a un administrador.
     *
     * @return mixed
     */
    public function storeLogic()
    {
        DB::transaction(function (){
            $this->row = Address::create($this->request->validated() + ['user_id' => $this->user->id]);
        });
        return $this->row;
    }
}
