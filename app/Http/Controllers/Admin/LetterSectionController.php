<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Image\StorageController;
use App\Http\Requests\LetterSectionOrderRequest;
use App\Http\Requests\LetterSectionRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\LetterSectionResource;
use App\Models\Branch;
use App\Models\LetterSection;
use App\Services\LetterSectionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LetterSectionController extends Controller
{
    private LetterSectionService $service;

    public function __construct(LetterSectionService $service)
    {
        $this->service = $service;
    }

    public function index(PaginateRequest $request, Branch $branch): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return LetterSectionResource::collection($this->service->list($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(LetterSectionRequest $request, Branch $branch): LetterSectionResource | \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        $find = LetterSection::where(["name" => $request->name, "branch_id" => $branch->id])->first();
        if($find){
            return response(['status' => false, 'message' => 'Ya existe una sección con ese nombre', 'errors' => ['name' => ['Ya existe una sección con ese nombre']]], 422);
        }
        if ($branch->option == 1){
            return response(['status' => false, 'message' => 'Esta sucursal no tiene permiso para personalizar'], 422);
        }
        try {
            return new LetterSectionResource($this->service->store($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(Request $request, LetterSection $letterSection): \Illuminate\Http\Response | LetterSectionResource
    {
        try {
            return new LetterSectionResource($this->service->show($letterSection, $request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function changeOrder(LetterSectionOrderRequest $request, LetterSection $letterSectionOne, LetterSection $letterSectionTwo)
    {
        try {
            return $this->service->changeOrder($request, $letterSectionOne, $letterSectionTwo);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(LetterSectionRequest $request, LetterSection $letterSection): LetterSectionResource | \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        $branch = $letterSection->branch;
        if ($branch->option == 1){
            return response(['status' => false, 'message' => 'Esta sucursal no tiene permiso para personalizar'], 422);
        }
        try {
            return new LetterSectionResource($this->service->update($request, $letterSection));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(LetterSection $letterSection): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->service->destroy($letterSection);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public array $tables = [
        ['name' => 'Bebidas', 'order' => 1, 'description' => 'Bebidas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Principal', 'order' => 2, 'description' => 'Principal descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Postres', 'order' => 3, 'description' => 'Postres descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Entradas', 'order' => 4, 'description' => 'Entradas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Ensaladas', 'order' => 5, 'description' => 'Ensaladas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
    ];

    public function seeder(Branch $branch): void
    {

        DB::transaction(function () use ($branch) {

            //este codigo se hace 1 vez pues la imagen de las cartas es la misma
            $tmpFile = tempnam(sys_get_temp_dir(), 'img_');
            $contents = Http::get($this->tables[0]['image'])->body();
            //se descarga la imagen 1 se guarda en el proyecto
            file_put_contents($tmpFile, $contents);

            $filename = basename(parse_url($this->tables[0]['image'], PHP_URL_PATH));
            $mimeType = mime_content_type($tmpFile);
            $image = new UploadedFile(
                $tmpFile,
                $filename ?: Str::random(10) . '.jpg',
                $mimeType,
                null,
                true // Mark as test file (so it won't be deleted by PHP after request)
            );

            foreach ($this->tables as $table) {
                $letter = LetterSection::create([
                    'name' => $table['name'],
                    'order' => $table['order'],
                    'description' => $table['description'],
                    'status' => $table['status'],
                    "branch_id" => $branch->id,
                ]);

                // $letter
                //     ->addMediaFromUrl($table['image'])
                //     ->toMediaCollection('letter-section');
                $manager = new StorageController();
                    if($table['image']){
                        $manager->alwaysSaveAnImage(LetterSection::class, $letter->id,$image);
                    }

                // //guardar url de todas la imagenes - cambiar a imagen por imagen
                // $array = Media::where('url_default', '=' ,null)->get();
                // foreach($array as $media){
                //     $media->url_default = $media->getUrl();
                //     $media->save();
                // }
            }
        });
    }

}
