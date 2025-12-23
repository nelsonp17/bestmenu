<?php

namespace App\Services;

use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\LetterSectionOrderRequest;
use App\Http\Requests\LetterSectionRequest;
use App\Http\Requests\PaginateRequest;
use App\Models\Branch;
use App\Models\Item;
use App\Models\LetterSection;
use App\Models\LetterSectionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class LetterSectionService
{
    protected $filter = [
        'name',
        'description',
        'state',
        'order',
        'image',
    ];
    public $letterSection;


    public function list(PaginateRequest $request, Branch $branch)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            if($branch->option == 1){
                $branchMain = Branch::where('is_main', true)->first();
                if ($request->boolean("show_letters")) {
                    $letters = LetterSection::where('branch_id', $branchMain->id)->with('items.item.extras', 'items.item.tax', 'items.item.category')
                        ->where(function ($query) use ($requests) {
                        foreach ($requests as $key => $request) {
                            if (in_array($key, $this->filter)) {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }

                    })->orderBy($orderColumn, $orderType)->$method(
                        $methodValue
                    );
                    foreach ($letters as $letter) {
                        $letter->show_letters = true;
                    }
                } else {
                    $letters = LetterSection::where('branch_id', $branchMain->id)->where(function ($query) use ($requests) {
                        foreach ($requests as $key => $request) {
                            if (in_array($key, $this->filter)) {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }

                    })->orderBy($orderColumn, $orderType)->$method(
                        $methodValue
                    );
                }
            }else{
                if ($request->boolean("show_letters")) {
                    $letters = LetterSection::where('branch_id', $branch->id)->with('items.item.extras', 'items.item.tax', 'items.item.category')
                        ->where(function ($query) use ($requests) {
                        foreach ($requests as $key => $request) {
                            if (in_array($key, $this->filter)) {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }

                    })->orderBy($orderColumn, $orderType)->$method(
                        $methodValue
                    );
                    foreach ($letters as $letter) {
                        $letter->show_letters = true;
                    }
                } else {
                    $letters = LetterSection::where('branch_id', $branch->id)->where(function ($query) use ($requests) {
                        foreach ($requests as $key => $request) {
                            if (in_array($key, $this->filter)) {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }

                    })->orderBy($orderColumn, $orderType)->$method(
                        $methodValue
                    );
                }
            }

            return $letters;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function show(LetterSection $letterSection, Request $request): LetterSection
    {
        try {
            if ($request->boolean("show_letters")){
                $letterSection->load('items.item.category', 'items.item.tax', 'items.item.extras');
                $letterSection->show_letters = true;
            }
            return $letterSection;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function store(LetterSectionRequest $request, Branch $branch)
    {
        try {

            DB::transaction(function () use ($request, $branch) {
                $this->letterSection = LetterSection::create($request->validated() + ['branch_id' => $branch->id]);

                $manager = new StorageController();
                if($request->hasFile('image')){
                    $manager->alwaysSaveAnImage(LetterSection::class, $this->letterSection->id, $request->file("image"));
                }
            });
            return $this->letterSection;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function update(LetterSectionRequest $request, LetterSection $letterSection)
    {
        try {
            $update = tap($letterSection)->update($request->validated());
            $manager = new StorageController();
            if($request->hasFile('image')){
                $manager->alwaysSaveAnImage(LetterSection::class, $letterSection->id, $request->file("image"));
            }
            return $update;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function changeOrder(LetterSectionOrderRequest $request, LetterSection $letterSectionOne, LetterSection $letterSectionTwo)
    {
        try {
            $validatedData = $request->validate([
                'item_one_order' => 'required|integer',
                'item_two_order' => 'required|integer',
            ]);

            // Actualizar los registros y obtener los modelos actualizados
            $op1 = $letterSectionOne->update(['order' => $validatedData['item_one_order']]);
            $op2 = $letterSectionTwo->update(['order' =>  $validatedData['item_two_order']]);

//             Verificar si las actualizaciones se realizaron correctamente
            if ($op1 && $op2) {
                return response()->json([
                    'message' => 'Los registros se han actualizado correctamente.',
                    'data' => [
                        'result' => true,
                    ]
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Ocurrió un error al actualizar los registros.',
                    'data' => [
                        'result' => false,
                    ]
                ], 500);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(LetterSection $letterSection)
    {
        try {
            // Obtener el orden del registro que se va a eliminar
            $deletedOrder = $letterSection->order;

            // Eliminar el registro
            $letterSection->delete();

            // Actualizar los registros posteriores
            LetterSection::where('order', '>=', $deletedOrder)->decrement('order');


        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }



    public function asociarItems()
    {
        try {
            $firstLetterSection = LetterSection::first();
            $allItems = Item::select('id')->get();

            foreach ($allItems as $item) {

                if($item->letter == null){
                    // asociamos un item
                    LetterSectionItem::create( ['item_id' => $item->id, 'letter_section_id' => $firstLetterSection->id] );
                }
            }
            return response()->json(["result" => true]);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
        }
    }
}
