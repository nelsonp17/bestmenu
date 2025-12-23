<?php

namespace App\Services;

use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\Tax;
// use App\Enums\TaxType;
use App\Http\Requests\TaxRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Libraries\QueryExceptionLibrary;

class TaxService
{
    protected array $taxFilter = [
        'name',
        'tax_rate',
        'status'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            [$orderColumn,$orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            $tax = Tax::where("status", true)->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->taxFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn,$orderType)->$method(
                $methodValue
            );

            // foreach ($tax as $t) {
            //     $t->is_show_button_delete = $t->itemsAll->count() == 0;
            // }
            return $tax;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(TaxRequest $request)
    {
        try {
            return Tax::create($request->validated());
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(TaxRequest $request, Tax $tax)
    {
        try {
            return tap($tax)->update($request->validated());
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(Tax $tax): void
    {
        try {
            // $checkItem = $tax->items->whereNull('deleted_at');
            // if (!blank($checkItem)) {
            //     try {
            //         DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            //         $tax->delete();
            //         DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            //     } catch (PDOException $e) {
            //         // Manejar la excepción específica
            //         if ($e->getCode() === '42704') {
            //             // La configuración no es reconocida
            //             // Puedes proporcionar un mensaje de error más específico o intentar una alternativa
            //             throw new Exception(trans('all.message.tax_in_use'), 422);
            //         } else {
            //             // Manejar otras excepciones
            //             throw new Exception($e->getMessage(), 422);
            //         }
            //     }
            // } else {
            //     $tax->delete();
            // }
            $tax->delete();
        } catch (Exception $exception) {
            Log::info(QueryExceptionLibrary::message($exception));
            throw new Exception(QueryExceptionLibrary::message($exception), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(Tax $tax): Tax
    {
        try {
            return $tax;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
