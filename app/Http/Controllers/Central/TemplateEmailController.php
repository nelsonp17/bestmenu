<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\TemplateEmailRequest;
use App\Models\TemplateEmail;
use App\Models\TemplateEmailAction;
use Illuminate\Support\Facades\DB;

class TemplateEmailController extends CrudAbstract
{

    public function __construct()
    {
        parent::__construct();
    }

    public array $filter = [
        "slug", "template_id", "name_unique", "category"
    ];
    public function resources()
    {
        return response()->json(['data'=> $this->rows]);
    }

    public function resource()
    {
        return response()->json(['data'=> $this->row]);
    }

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }
    public function store(TemplateEmailRequest $request)
    {
        return $this->parentStore($request);
    }
    public function show(TemplateEmailRequest $row)
    {
        return $this->parentShow($row);
    }
    public function destroy($id) {
        return $this->parentDestroy(null, TemplateEmail::find($id));
    }

    public function update(TemplateEmailRequest $request, int $id)
    {
        return $this->parentUpdate($request, TemplateEmail::find($id));
    }


    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($this->request);

            return TemplateEmail::where(function ($query) {
                foreach ($this->request as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });

    }

    public function storeLogic()
    {
        DB::transaction(function () {
            $this->row = TemplateEmail::create($this->request->validated());
        });
        return $this->row;
    }

}
