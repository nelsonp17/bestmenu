<?php

namespace App\Http\Controllers\Image;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SettingController;
use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\ID;
use Appwrite\InputFile;
use Exception;
//use Illuminate\Http\File;
use Illuminate\Support\Env;
use Appwrite\Services\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
//use Smartisan\Settings\Facades\Settings;
use voku\helper\ASCII;
//use Webpatser\Uuid\Uuid;
use function PHPUnit\Framework\throwException;

class ManagerStorageController extends Controller
{
    private string $endpoint;
    private string $secret;
    private string $project;
    private string $bucketId;
    protected $client;
    protected $storage;
    protected $tenantId = null;
    //protected $bucketIdDev = '675a05e9001e4eb35003';

    /**
     * @throws AppwriteException
     * @throws Exception
     */
    public function __construct()
    {
        $this->endpoint = env("APPWRITE_ENDPOINT");
        $this->secret = env("APPWRITE_API_SECRET");
        $this->project = env("APPWRITE_PROJECT_ID");
        $this->bucketId = env("APPWRITE_BUCKET_ID", '');

        $this->client = new Client();
        $this->client
            ->setEndpoint($this->endpoint) // Your API Endpoint
            ->setProject($this->project) // Your project ID
            ->setKey($this->secret) // Your secret API key
            ->setSelfSigned() // Use only on dev mode with a self-signed SSL cert
        ;
        $this->storage = new Storage($this->client);


        // si no se establece en el archivo de configuración se verifica que esté en settings o se crea
        if( empty($this->bucketId)){
            $bucketId = SettingController::get('appwrite_storage', "bucketId");

            if(empty($bucketId)){
                Log::error(ManagerStorageController::class . " error bucketID no definido");
                throw new Exception("bucketID no definido");
                // creo el bucket para el proyecto
//                $bucketName = $this->generateString();
//                $bucket = $this->createBucket($bucketName);
//                SettingController::set('appwrite_storage', "bucketId", $bucket['$id']);
//                $bucketId = $bucket['$id'];
            }
            $this->bucketId = $bucketId;
        }

    }

    public function getTenant()
    {
        if($this->tenantId != null) return;

        try {
            $tenantId = tenancy()->tenant->id;
        }catch (Exception $exception){
            $tenantId = 'central';
        }

        $this->tenantId = $tenantId;

    }

    /**
     * @throws AppwriteException
     * response: {
            "$id": "fc31b3c0-b743-11ef-8ffc-d7f543929b71",
            "bucketId": "67584d580037dd412bd8",
            "$createdAt": "2024-12-10T22:13:31.744+00:00",
            "$updatedAt": "2024-12-10T22:13:31.744+00:00",
            "$permissions": [],
            "name": "testing-1200x900.jpg",
            "signature": "2bfe26f79ea16b00b1392c524d689726",
            "mimeType": "image/jpeg",
            "sizeOriginal": 96116,
            "chunksTotal": 1,
            "chunksUploaded": 1
        }
     */
    protected function upload($file, string $fileID = '', array $permissions = []): false|array
    {
        try {
            $inputFile = InputFile::withPath($file->getRealPath(), $file->getClientMimeType(), $file->getClientOriginalName());

            if (empty($fileID)) {
                $fileID = ID::unique();
            }
            return $this->storage->createFile(
                $this->bucketId,
                $fileID,
                $inputFile,
                $permissions // optional
            );
        } catch (Exception $e) {
            return false;
        }
    }

    protected function download(string $fileID): ?\Symfony\Component\HttpFoundation\StreamedResponse
    {
        try {
            $find = $this->findWithFileId($fileID);

            if ( empty($find) ){
                return null;
            }

            $result = $this->storage->getFileDownload(
                bucketId: $this->bucketId,
                fileId: $fileID
            );

            $fileName = $find['name'];
            $mimeType = $find['mimeType'];
            $headers = [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
            ];

            return Response::streamDownload(function () use ($result) {
                echo $result;
            }, $fileName, $headers);
        } catch (AppwriteException $e) {
            // Manejar el error de Appwrite
            return null;
        } catch (Exception $e) {
            // Manejar otros posibles errores
            return null;
        }
    }


    /*
     * response: {
            "$id": "67588993001695075af3",
            "bucketId": "67584d580037dd412bd8",
            "$createdAt": "2024-12-10T18:33:57.724+00:00",
            "$updatedAt": "2024-12-10T18:33:57.724+00:00",
            "$permissions": [
                "read(\"user:67577ffd001b8fbcdacc\")",
                "update(\"user:67577ffd001b8fbcdacc\")",
                "delete(\"user:67577ffd001b8fbcdacc\")"
            ],
            "name": "78501618239341906.png",
            "signature": "70b82b94b45c94840b1c9e8c9a4ba65c",
            "mimeType": "image/png",
            "sizeOriginal": 108830,
            "chunksTotal": 1,
            "chunksUploaded": 1
        }
     *
     * */
    protected function findWithFileId(string $fileID): false|array
    {
        try {
            return $this->storage->getFile(
                $this->bucketId,
                $fileID,
            );
        }catch (Exception $e){
            return false;
        }
    }

    protected function delete(string $fileID): false|string
    {
        try {
            return $this->storage->deleteFile(
                $this->bucketId,
                $fileID,
            );
        }catch (Exception $e){
            return false;
        }
    }

    /*
     *
     * response: {
         * "$id": "72a7a850-b74c-11ef-a818-434872caed0c",
            "bucketId": "67584d580037dd412bd8",
            "$createdAt": "2024-12-10T23:15:01.676+00:00",
            "$updatedAt": "2024-12-10T23:15:01.676+00:00",
            "$permissions": [],
            "name": "testing-1200x900.jpg",
            "signature": "2bfe26f79ea16b00b1392c524d689726",
            "mimeType": "image/jpeg",
            "sizeOriginal": 96116,
            "chunksTotal": 1,
            "chunksUploaded": 1
        }
     *
     * */
    protected function update(string $oldFileID, $file, string $newFileID = '', array $permissions = [], string $type_file = "File"): false|array
    {
        try {
            $this->delete($oldFileID); // Eliminamos

            // creamos el nuevo archivo
            $inputFile = null;
            if($type_file == 'File'){
                $inputFile = InputFile::withPath($file->getRealPath());
            }else if($type_file == 'InputFile'){
              $inputFile = $file;
            }else{
                $inputFile = InputFile::withPath($file);
            }

            if (empty($newFileID)) {
                $newFileID = ID::unique();
            }
            return $this->storage->createFile(
                $this->bucketId,
                $newFileID,
                $inputFile,
                $permissions // optional
            );
        } catch (Exception $e) {
            return false;
        }
    }

    protected function generateString(): string
    {
        // Genera una cadena aleatoria única
        $randomString = Str::random(5);
        // Obtiene la marca de tiempo actual en formato microsegundos
        $timestamp = microtime(true);

        // Combina todos los elementos para formar el ID único
        $uniqueId = $timestamp . '_' . $randomString;

        // 1733868362.0766_rc3X3BH1BK
        // 1733868375.7662_EjWgaILytJ
        //dd($uniqueId);
        return $uniqueId;
    }


    protected function getUrl(string $fileID): string
    {
        if($fileID==''){
            return '';
        }
        return "$this->endpoint/storage/buckets/$this->bucketId/files/$fileID/view?project=$this->project";
    }

    protected function getCustomUrl(string $fileID,string $bucketID): string
    {
        if($fileID==''){
            return '';
        }
        return "$this->endpoint/storage/buckets/$bucketID/files/$fileID/view?project=$this->project";
    }

    /**
     * @throws AppwriteException
     */
    public function uploadDir($nameDir, $callback=null): array|string
    {
        $directory = public_path('images/upload_appwrite/'. $nameDir);

        // Verifica si el directorio existe
        if (File::exists($directory)) {
            // Obtiene todos los archivos del directorio
            $files = File::files($directory);
            $data = [];
            foreach ($files as $file) {
                // Llama a tu método de subida, pasando la ruta del archivo
                $fileId = ID::unique();
                //crea los archivos y obtiene su informacion, como el id del archivo, ruta, nombre, etc.
                $tmp = $this->uploadInput($file, $fileId, []);
                $data[$file->getFilename()] = $tmp;

                if($callback!=null && $tmp!=false){
                    $callback($file, $tmp);
                }
            }

            return $data;
        }

        // Maneja el caso en el que el directorio no exista
        return 'El directorio ' . $directory . ' no existe.';
    }


    /**
     * @throws AppwriteException
     * response: {
            "$id": "fc31b3c0-b743-11ef-8ffc-d7f543929b71",
            "bucketId": "67584d580037dd412bd8",
            "$createdAt": "2024-12-10T22:13:31.744+00:00",
            "$updatedAt": "2024-12-10T22:13:31.744+00:00",
            "$permissions": [],
            "name": "testing-1200x900.jpg",
            "signature": "2bfe26f79ea16b00b1392c524d689726",
            "mimeType": "image/jpeg",
            "sizeOriginal": 96116,
            "chunksTotal": 1,
            "chunksUploaded": 1
        }
     */
    protected function uploadInput($file, string $fileID = '', array $permissions = []): false|array
    {
        try {
            $inputFile = InputFile::withPath($file->getRealPath());

            if (empty($fileID)) {
                $fileID = ID::unique();
            }
            return $this->storage->createFile(
                $this->bucketId,
                $fileID,
                $inputFile,
                $permissions // optional
            );
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * @throws AppwriteException
     */
    protected function createBucket(string $name)
    {
        return $this->storage->createBucket(ID::unique(), $name, ['read("any")']);
    }

    /**
     * @throws AppwriteException
     */
    public function clearBucket(): bool
    {
        try{
            if(!empty($this->bucketId)){
                return true;
            }
            $listFiles = $this->storage->listFiles( bucketId: $this->bucketId);
            foreach ($listFiles['files'] as $file) {
                $this->delete($file['$id']);
            }
            return true;
        }catch (Exception $exception){
            return false;
        }
    }

    /**
     * @throws AppwriteException
     */
    protected function listFilesBucket(string $search): array
    {
        return $this->storage->listFiles(
            bucketId: $this->bucketId,
            queries: [], // optional
            search: $search // optional
        );
    }
}
