<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\TemplateEmailActionsRequest;
use App\Models\TemplateEmailAction;
use App\Services\EmailMicroservice;
use Illuminate\Support\Facades\DB;

class TemplateEmailActionsController extends CrudAbstract
{

    public array $filter = [
        "class_type", "class_method", "action_type", "template_email_id"
    ];

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }
    public function store(TemplateEmailActionsRequest $request)
    {
        return $this->parentStore($request);
    }
    public function show(TemplateEmailActionsRequest $company)
    {
        return $this->parentShow($company);
    }
    public function destroy($id)
    {
        return $this->parentDestroy(null, TemplateEmailAction::find($id));
    }

    public function update(TemplateEmailActionsRequest $request, int $id)
    {
        return $this->parentUpdate($request, TemplateEmailAction::find($id));
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($this->request);

            $this->rows = TemplateEmailAction::with('templateEmail')->where(function ($query) {
                foreach ($this->request as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
            return $this->rows;
        });

    }

    public function storeLogic()
    {
        DB::transaction(function () {
            $this->row = TemplateEmailAction::create($this->request->validated());
        });
        return $this->row;
    }

    public function getTemplate(string $className, string $methodName, string $actionType='')
    {
        if (empty($actionType)){
            $template = TemplateEmailAction::where(['class_type' => $className, 'class_method' => $methodName])->with('templateEmail')->first();
        }else{
            $template = TemplateEmailAction::where(['action_type' => $actionType])->with('templateEmail')->first();
        }
        return $template;
    }
    public function setVars(array $vars, array $newVars):array
    {
        // Recorre el array principal ($vars) con su índice
        foreach ($vars as $index => $var) {
            // Recorre el array interno ($var) con su índice
            foreach ($var as $key => $item) {
                foreach ($newVars as $key2 => $value) {
                    if (isset($item["name"]) && $item["name"] == $key2){
                        // Accede al elemento original usando los índices y modifica su valor
                        $vars[$index][$key]["value"] = $value;
                    }
                }

            }
        }

        return $vars;
    }
}
