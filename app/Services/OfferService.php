<?php

namespace App\Services;


use App\Http\Controllers\UtilsController;
use Exception;
use Carbon\Carbon;
use App\Enums\Status;
use App\Http\Controllers\Image\StorageController;
use App\Models\Offer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OfferRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ChangeImageRequest;

class OfferService
{
    public $offer;
    protected $offerFilter = [
        'name',
        'amount',
        'status',
        'start_datetime',
        'end_datetime',
        'discount',
        'offert_menu_id',
        'offert_carta_id',
        'branch_id'
    ];

    protected $exceptFilter = [
        'excepts'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);
            $limit       = $request->get('limit') ? $request->get('limit') : '';

            return Offer::with('items')->where('branch_id', $request->get('branch_id'))->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->offerFilter)) {
                        if ($key == "start_datetime") {
                            $start_datetime  = Date('Y-m-d H:i:s', strtotime($request));
                            $query->whereDate($key, '>=', $start_datetime);
                        } else if ($key == "end_datetime") {
                            $end_datetime  = Date('Y-m-d H:i:s', strtotime($request));
                            $query->whereDate($key, '<=', $end_datetime);
                        } else {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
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
            })->limit($limit)->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function activeWise(PaginateRequest $request)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);
            $limit       = $request->get('limit') ? $request->get('limit') : '';

            return Offer::with('items')->where('branch_id', $request->get('branch_id'))->where('end_datetime', '>=', now()->toDateTimeString())->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->offerFilter)) {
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
            })->limit($limit)->orderBy($orderColumn, $orderType)->$method(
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
    public function store(OfferRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $this->offer = Offer::create([
                    'name'       => $request->name,
                    // 'slug'       => Str::slug($request->name),
                    'amount'     => $request->amount,
                    'start_datetime' => Carbon::parse($request->start_date)->setTimeFromTimeString($request->start_time)->toDateTimeString(),
                    'end_datetime'   => Carbon::parse($request->end_date)->setTimeFromTimeString($request->end_time)->toDateTimeString(),
                    'status'     => $request->status,
                    'discount'   => $request->discount,
//                    'category_id'     => $request->category_id,
                    'menu_food_id'  => $request->offert_menu_id,
                    'item_id' => $request->offert_carta_id,
                    'applies_to' => $request->applies_to,
                    'branch_id' => $request->branch_id,


                ]);
                if ($request->image) {
                    $manager = new StorageController();
                    //guardar url de todas la imagenes - cambiar a imagen por imagen
                    $manager->alwaysSaveAnImage(Offer::class, $this->offer->id, $request->image, $request->file('image'));
                } elseif ($request->selected_item_image) {
                    // Descargar la imagen desde la URL y guardarla como imagen de la oferta
                    try {
                        $imageContents = @file_get_contents($request->selected_item_image);
                        if ($imageContents !== false) {
                            $tmpFilePath = sys_get_temp_dir() . '/' . uniqid('offer_img_') . '.jpg';
                            file_put_contents($tmpFilePath, $imageContents);
                            $manager = new StorageController();
                            $manager->alwaysSaveAnImage(Offer::class, $this->offer->id, new \Illuminate\Http\File($tmpFilePath));
                            // Eliminar el archivo temporal después de guardarlo
                            @unlink($tmpFilePath);
                        } else {
                            \Illuminate\Support\Facades\Log::error('No se pudo descargar la imagen desde la URL proporcionada: ' . $request->selected_item_image);
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Error al descargar o guardar la imagen desde la URL: ' . $e->getMessage());
                    }
                }
                // $this->offer->addMedia($request->image)->toMediaCollection('offer');
                // $array = Media::where('url_default', '=' ,null)->get();
                // foreach($array as $media){
                //     $media->url_default = $media->getUrl();
                //     $media->save();
                // }
            });
            return $this->offer;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(OfferRequest $request, Offer $offer)
    {
        try {
            DB::transaction(function () use ($request, $offer) {
                $this->offer       = $offer;
                $offer->name       = $request->name;
                $offer->amount     = $request->amount;
                $offer->start_datetime = Carbon::parse($request->start_date)->setTimeFromTimeString($request->start_time)->toDateTimeString();
                $offer->end_datetime   = Carbon::parse($request->end_date)->setTimeFromTimeString($request->end_time)->toDateTimeString();
                $offer->status     = $request->status;
                $offer->discount   = $request->discount;
                $offer->menu_food_id  = $request->offert_menu_id;
                $offer->item_id = $request->offert_carta_id;
                $offer->applies_to = $request->applies_to;
                $offer->branch_id = $request->branch_id;

                $offer->save();
            });
            return $this->offer;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(Offer $offer)
    {
        try {
            $offer->forceDelete();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(Offer $offer): Offer
    {
        try {
            return $offer;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function changeImage(ChangeImageRequest $request, Offer $offer): Offer
    {
        try {
            if ($request->image) {
                // $offer->clearMediaCollection('offer');
                // $offer->addMedia($request->image)->toMediaCollection('offer');
                $manager = new StorageController();
                $manager->alwaysSaveAnImage(Offer::class, $offer->id, $request->image, $request->file('image'));
                // //guardar url de todas la imagenes - cambiar a imagen por imagen
                // $array = Media::where('url_default', '=' ,null)->get();
                // foreach($array as $media){
                //     $media->url_default = $media->getUrl();
                //     $media->save();
                // }
            }
            return $offer;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function offerItemByDate(Request $request): \Illuminate\Database\Eloquent\Collection
    {
        try {
            return Offer::with('offerItems')->where('branch_id', $request->get('branch_id'))->where(['status' => Status::ACTIVE])->get()->filter(function ($offer) {
                if (Carbon::now()->between($offer->start_datetime, $offer->end_datetime)) {
                    return $offer;
                }
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
