<?php

namespace App\Services;


use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\UtilsController;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use App\Models\TypeRestaurant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Libraries\QueryExceptionLibrary;
use App\Http\Requests\TypeRestaurantRequest;
use App\Http\Requests\TypeRestaurantUpdateRequest;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TypeRestaurantService
{
    protected array $filter = [
        'slug',
        'description',
        'status'
    ];

    protected array $exceptFilter = [
        'excepts'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);


            return TypeRestaurant::where(function ($query) use ($requests) {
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
                })
                ->when($request->input('name'), function (Builder $query) use ($request) {
                    $query->where('name', 'ilike', "%{$request->input('name')}%");
                })
                ->orderBy($orderColumn, $orderType)->$method(
                    $methodValue
                );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(TypeRestaurantRequest $request)
    {
        try {
            $TypeRestaurant = TypeRestaurant::create($request->validated() + ['slug' => Str::slug($request->name)]);
            $manager = new StorageController();
            if($request->hasFile('image')){
                $manager->alwaysSaveAnImage(TypeRestaurant::class, $TypeRestaurant->id, $request->file("image"));
            }
//            if ($request->image) {
//                $TypeRestaurant->addMediaFromRequest('image')->toMediaCollection('type-restaurant');
//
//                //guardar url de todas la imagenes - cambiar a imagen por imagen
//                $array = Media::where('url_default', '=', null)->get();
//                foreach ($array as $media) {  
//                    $media->url_default = $media->getUrl();
//                    $media->save();
//                }
//            }
            return $TypeRestaurant;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(TypeRestaurantUpdateRequest $request, TypeRestaurant $TypeRestaurant): TypeRestaurant
    {
        try {
            $TypeRestaurant->update($request->all() + ['slug' => Str::slug($request->name)]);
            $manager = new StorageController();
            if($request->hasFile('image')){
                $manager->alwaysSaveAnImage(TypeRestaurant::class, $TypeRestaurant->id, $request->file("image"));
            }
//            if ($request->image) {
//                $TypeRestaurant->clearMediaCollection('type-restaurant');
//                $TypeRestaurant->addMediaFromRequest('image')->toMediaCollection('type-restaurant');
//
//                //guardar url de todas la imagenes - cambiar a imagen por imagen
//                $array = Media::where('url_default', '=', null)->get();
//                foreach ($array as $media) {
//                    $media->url_default = $media->getUrl();
//                    $media->save();
//                }
//            }
            return $TypeRestaurant;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function destroy(TypeRestaurant $typeRestaurant): void
    {
        try {
            //estas 2 lineas de codigo borran la imagen de nuestra cloud si se requiereb
            // $manager = new StorageController();
            // $manager->alwaysDeleteAnImage(TypeRestaurant::class,$typeRestaurant->id);
            $typeRestaurant->delete();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception(QueryExceptionLibrary::message($exception), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function show(TypeRestaurant $typeRestaurant): TypeRestaurant
    {
        try {
            return $typeRestaurant;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
