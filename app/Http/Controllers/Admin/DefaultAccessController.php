<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SettingController;
use App\Models\Branch;
use App\Models\DefaultAccess;
//use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class DefaultAccessController extends CrudAbstract
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware(["auth:sanctum"]);
    }

    /**
     * Explicacion del algoritmo, primero en Users guardamos el branch id, desconozco en que momento se guarda por los momentos
     * el usuario de john doe guarda en 0 siempre, supongo que es por ser admin de nuestro tenant, no tiene un branch asignado por default y por ello es que pueda tener acceso a todas las sucursales(suposicion)
     *
     * cuando ejecutamos store or update  ocurren 2 cosas
     *
     * 1 - verificamos si se tiene el id en el request, en caso correcto, observamos si el usuario tiene un branch id asignado distinto de 0
     *
     *      en caso correcto el acceso va a ser hacia el branch que tenga el usuario asignado
     *      En caso contrario, si el branch id es 0, se asigna el acceso al branch que tenga el request, supongo que por ser admin
     *
     * 2 - Si el request no tiene branch id, se crea un acceso a item (comportamiento indeterminado)
     *
     * luego de esto, se crea un acceso al usuario logueado con un default_id(branch_id) y se guarda en la db
     */

    public function index()
    {

        return $this->tryCatch(function () {
            $userId = Auth::id();
            $accessSettings = DefaultAccess::where('user_id', $userId)->pluck('default_id', 'name')->all();
//            $accessSettings = DefaultAccess::where('user_id', $userId)
//                                           ->pluck('default_id', 'name') // Genera una colección de ['name' => 'default_id']
//                                           ->all(); // Convierte la colección en un array PHP

//            dd($userId, $accessSettings);

            // $defaultAccessCollection = DefaultAccess::where('user_id', $userId)->get();
            // $this->row = $defaultAccessCollection;
            $this->row = $accessSettings;
            return $this->resource();
        });

    }

    public function storeOrUpdate( Request $request )
    {
        return $this->parentStore($request);
    }

    public function updateLogic()
    {
    }

    public function listLogic()
    {
    }

    public function deleteLogic()
    {
    }

    public function storeLogic()
    {
        $branchId = $this->request->input('branch_id');
        if (empty($branchId)){
            return $this->show(); // No data to process
        }

        // Validar que el branch_id existe y pertenece a una sucursal válida
        $branch = Branch::find($branchId);
        if (!$branch) {
            throw new \Exception('Sucursal no encontrada');
        }

        $tenantUser = Auth::guard('Tenant')->user();
        if($tenantUser==null){
            $tenantUser = Auth::user(); //si el usuario es nulo, probablemente es un usuario admin de central
        }

        $defaultAccess = DefaultAccess::where('user_id', $tenantUser->id)->where('name', 'branch_id')->get();
        if(count($defaultAccess) > 1){
            foreach ($defaultAccess as $d){
                $d->delete();
            }
        }

        $defaultAccess = DefaultAccess::firstOrNew([
            'user_id' => $tenantUser->id, // Use the authenticated tenant user's ID
            'name'    => 'branch_id'
        ]);
        $defaultAccess->default_id = $branchId;
        $defaultAccess->save();
        SettingController::set("user.$tenantUser->id", 'branch_id', $branchId);

        $this->row = ['branch_id' => $defaultAccess->default_id];
        return $this->row;

    }
}
