<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Models\Customer;
use App\Http\Requests\CustomerRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\CustomerResource;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Http\JsonResponse;

/**
 * Controlador para gestionar los clientes en el panel de administración.
 * Extiende CrudAbstract para funcionalidades CRUD básicas.
 */
class CustomerController extends CrudAbstract
{
    /**
     * Array de campos permitidos para filtrar en las consultas de listado.
     * @var array
     */
    public array $filter = ['name', 'email', 'nif', 'phone', 'address', 'cod_country', 'cod_state', 'city_id', 'zip_code',  'status', 'country_code'];

    /**
     * Constructor de CustomerController.
     * Inicializa el constructor padre y aplica middleware de permisos a las acciones CRUD.
     */
    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:customers_create'])->only('store');
//        $this->middleware(['permission:customers_edit'])->only('update');
//        $this->middleware(['permission:customers_delete'])->only('destroy');
//        $this->middleware(['permission:customers_show'])->only('show');
    }

    /**
     * Lista los clientes utilizando la lógica de paginación del controlador padre.
     *
     * @param PaginateRequest $request La solicitud con los parámetros de paginación y filtros.
     * @return JsonResponse La respuesta JSON con la lista paginada de clientes.
     */
    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }

    /**
     * Almacena un nuevo cliente utilizando la lógica del controlador padre.
     *
     * @param CustomerRequest $request La solicitud validada para crear el cliente.
     * @return JsonResponse La respuesta JSON con el cliente creado o un error.
     */
    public function store(CustomerRequest $request)
    {
        return $this->parentStore($request);
    }

    public function storeV1(CustomerRequest $request)
    {
        return $this->parentStore($request);
    }

    /**
     * Actualiza un cliente existente utilizando la lógica del controlador padre.
     *
     * @param CustomerRequest $request La solicitud validada con los datos para actualizar.
     * @param Customer $customer El modelo del cliente a actualizar.
     * @return JsonResponse La respuesta JSON con el cliente actualizado o un error.
     */
    public function update(CustomerRequest $request, Customer $customer)
    {
        return $this->parentUpdate($request, $customer);
    }

    /**
     * Elimina un cliente utilizando la lógica del controlador padre.
     *
     * @param Customer $customer El modelo del cliente a eliminar.
     * @return JsonResponse La respuesta JSON indicando el resultado de la eliminación.
     */
    public function destroy(Customer $customer)
    {
        return $this->parentDestroy(null, $customer);
    }

    /**
     * Muestra los detalles de un cliente específico utilizando la lógica del controlador padre.
     *
     * @param Customer $customer El modelo del cliente a mostrar.
     * @return JsonResponse La respuesta JSON con los detalles del cliente.
     */
    public function show(Customer $customer)
    {
        return $this->parentShow($customer);
    }

    /**
     * Lógica para listar clientes con paginación y filtros.
     * Este método es llamado internamente por `parentIndex` a través de `exec` y `paginate`.
     * Aplica filtros basados en los campos definidos en `$this->filter`.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Database\Eloquent\Collection
     * Colección paginada o no paginada de clientes.
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Customer::where(function ($query) use ($requests) {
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
     * Lógica para crear un nuevo cliente.
     * Este método es llamado internamente por `parentStore` a través de `exec`.
     *
     * @return Customer El modelo del cliente creado.
     * @throws HttpExceptionInterface
     */
        public function storeLogic()
    {
        return $this->tryCatch(function (){
            $request = $this->request->validated();

            // Si no hay teléfono, establecer country_code como cadena vacía
            if (empty($request['phone']) || $request['phone'] === '') {
                $request['country_code'] = '';
            }

            return Customer::create($request);
        }, 500, true);
    }

    /**
     * Lógica para actualizar un cliente existente.
     * Este método es llamado internamente por `parentUpdate` a través de `exec`.
     *
     * @return Customer El modelo del cliente actualizado.
     * @throws HttpExceptionInterface
     */
        public function updateLogic()
    {
        return $this->tryCatch(function (){
            $request = $this->request->validated();

            // Si no hay teléfono, establecer country_code como cadena vacía
            if (empty($request['phone']) || $request['phone'] === '') {
                $request['country_code'] = '';
            }

            $this->row->update($request);
            return $this->row;
        }, 500, true);
    }

    /**
     * Formatea una colección de clientes utilizando CustomerResource.
     * Sobrescribe el método del padre para usar un recurso específico.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection La colección de recursos de clientes.
     */
    public function resources()
    {
        return CustomerResource::collection($this->rows);
    }

    /**
     * Formatea un único cliente utilizando CustomerResource.
     * Sobrescribe el método del padre para usar un recurso específico.
     *
     * @return CustomerResource El recurso del cliente.
     */
    public function resource()
    {
        return new CustomerResource($this->row);
    }
}
