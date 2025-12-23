<?php

namespace App\Http\Controllers\Image;

use App\Models\Storage;
use Appwrite\AppwriteException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TestManagerStorageController extends ManagerStorageController
{
    /**
     * @throws AppwriteException
     * @throws \Exception
     *
     *
     */
    public function testUpload(Request $request): \Illuminate\Http\JsonResponse
    {
        $storage = new ManagerStorageController();


        if( $request->hasFile("file") ){
            $file = $request->file("file");
            $fileId = $request->file_id;
            $permission = [];

            if(empty($fileId)){
                $fileId = '';
            }
            $data = $storage->upload($file, $fileId, $permission);

            return response()->json([
                "data" => $data
            ], 201);

        }else{
            return response()->json(["data" => "No se adjunto una imagen"], 401);
        }




    }

    public function testUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $storage = new ManagerStorageController();

        if( $request->hasFile("file") ){
            $file = $request->file("file");
            $oldDileId = $request->old_file_id;
            $newFileId = $request->new_file_id;
            $permission = [];

            if(empty($newFileId)){
                $newFileId = '';
            }

            $data = $storage->update($oldDileId, $file, $newFileId, $permission);

            return response()->json([
                "data" => $data
            ], 201);

        }else{
            return response()->json(["data" => "No se adjunto una imagen"], 401);
        }




    }

    public function testDownload(Request $request): \Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse|null
    {
        $storage = new ManagerStorageController();

        if( $fileId = $request->file_id ){
            $data = $storage->download($fileId);

//            dd($data);
            return $data;

        }else{
            return response()->json(["data" => "Se requiere el fileId"], 401);
        }

    }
    public function testFind(Request $request): false|\Illuminate\Http\JsonResponse|array
    {
        $storage = new ManagerStorageController();

        if( $fileId = $request->file_id ){
            return $storage->findWithFileId($fileId);
        }else{
            return response()->json(["data" => "Se requiere el fileId"], 401);
        }

    }

    public function testDelete(Request $request)
    {
        $storage = new ManagerStorageController();

        if( $fileId = $request->file_id ){
            return $storage->delete($fileId);
        }else{
            return response()->json(["data" => "Se requiere el fileId"], 401);
        }

    }


    // subir las imagenes que esta en storage/app/
    public function uploadFiles(Request $request): \Illuminate\Http\JsonResponse
    {
        $storage = new ManagerStorageController();
//        $data = $storage->uploadDir("compress/");
        return response()->json(['data' => '$data']);
    }

    public StorageController $storageController;

    /**
     * @throws AppwriteException
     */
    public function testClearBucket(Request $request)
    {
        // Manejador Storage
        $this->storageController = new StorageController();

        $result = $this->storageController->clearBucket();
        $this->storageController->truncate();
        return response()->json(['result' => $result]);
    }

    public function testQr(Request $request)
    {

        return response()->json([], 200);

    }

}
