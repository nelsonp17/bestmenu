<?php

namespace App\Http\Controllers\Image;



use App\Models\Storage;
use Appwrite\AppwriteException;
use Exception;

class StorageController extends ManagerStorageController
{
    private array $data = [
        'class_type' => '',
        'class_id' => '',
        'filename' => '',
        'bucket_id' => '',
        'file_id' => '',
        'mime_type' => '',
        'order' => 1,
    ];


    public function setData(string $class_type, int|string $class_id, string $fileId, string $filename, string $bucketId, string $mimeType, int $order): void
    {
        $this->data = [
            'class_type' => $class_type,
            'class_id' => $class_id,
            'filename' => $filename,
            'bucket_id' => $bucketId,
            'file_id' => $fileId,
            'mime_type' => $mimeType,
            'order' => $order,
        ];
    }

    public function hasFiles(string $class_type, int|string $class_id, string $tenantId = ''): array
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        $storage = Storage::where(['class_type' => $class_type, "class_id" => $class_id, "tenant_id" => $this->tenantId])->orderBy("order", "desc")->get();
        $urls = [];
        foreach ($storage as $url) {
            $file_id = ($url != null) ? $url->file_id : '';
            $urls[$url->order] = $this->getUrl($file_id);
        }

        return $urls;
    }

    public function hasFirstFile(string $class_type, int|string $class_id, string $tenantId = ''): string
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        $storage = Storage::where(['class_type' => $class_type, "class_id" => $class_id, "tenant_id" => $this->tenantId])->first();
        $file_id = ($storage != null) ? $storage->file_id : '';
        return $this->getUrl($file_id);
    }
    public function hasFirstFileForName(string $name, string $class_type, int|string $class_id, bool $custom = false, string $tenantId = ''): string
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        $storage = Storage::where(["file_name" => $name, "class_id" => $class_id, "class_type" => $class_type, "tenant_id" => $this->tenantId])->first();
        $file_id = ($storage != null) ? $storage->file_id : '';
        if (!$custom) {
            return $this->getUrl($file_id);
        } else {
            if ($storage != null) {
                return $this->getCustomUrl($file_id, $storage->bucket_id);
            } else {
                return '';
            }
        }
    }

    /**
     * @throws AppwriteException
     */
    public function uploadFile(string $class_type, int|string $class_id, $file, string $fileId = '', array $permissions = [], string $tenantId = ''): bool
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        // buscamos si existe en la base de datos
        $reg = Storage::where(['class_type' => $class_type, 'class_id' => $class_id, "tenant_id" => $this->tenantId])->orderBy("order", "desc")->first();
        $order = ($reg != null) ? ((int) $reg->order) + 1 : 1;
        $fileStorage = $this->upload($file, $fileId, $permissions);
        if ($fileStorage === false) {
            return false; // no se pudo cargar el archivo
        }

        $reg = new Storage();
        $this->setData(
            $class_type,
            $class_id,
            $fileStorage['$id'],
            $fileStorage['name'],
            $fileStorage['bucketId'],
            $fileStorage['mimeType'],
            $order
        );

        return $this->save($reg);
    }

    // funcion para guardar siempre una imagen por registro (solo se permite una imagen por registro)

    /**
     * @throws AppwriteException
     * @throws Exception
     * $type_file = File | Path | InputFile
     */
    public function alwaysSaveAnImage(string $class_type, int|string $class_id, $file, string $type_file = "File", string $name = '', string $tenantId = ''): bool
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        // buscamos si existe en la base de datos
        $conditions = ['class_type' => $class_type, 'class_id' => $class_id, "tenant_id" => $this->tenantId];
        if ($name != '') {
            $conditions['file_name'] = $name;
        }
        $reg = Storage::where($conditions)->orderBy("order", "desc")->first();
        $save = false;
        $fileId = '';
        $permissions = [];

        if ($reg == null) {
            // es una operación de inserción de datos no es actualización de datos
            $reg = new Storage();
            $reg->tenant_id = $this->tenantId;
            $save = true;
        } else {
            $fileId = $reg->file_id;
        }

        $fileStorage = $this->update($fileId, $file, '', $permissions, $type_file);
        if ($fileStorage === false) {
            return false; // no se pudo cargar el archivo
        }

        $this->setData(
            $class_type,
            $class_id,
            $fileStorage['$id'],
            $name == '' ? $fileStorage['name'] : $name,
            $fileStorage['bucketId'],
            $fileStorage['mimeType'],
            1
        );

        return $this->save($reg, $save);
    }

    // funcion para eliminar siempre una imagen por registro (solo se permite una imagen por registro)
    public function alwaysDeleteAnImage(string $class_type, int|string $class_id, string $tenantId = ''): bool
    {
        if ($tenantId == '') {
            $this->getTenant();
        } else {
            $this->tenantId = $tenantId;
        }
        // buscamos si existe en la base de datos
        $reg = Storage::where(['class_type' => $class_type, 'class_id' => $class_id, "tenant_id" => $this->tenantId])->orderBy("order", "desc")->first();

        if ($reg != null) {
            $isDelete = $this->delete($reg->file_id);
            if (!$isDelete) {
                return false;
            }
            $reg->delete();
        }
        return true;
    }

    public function save(Storage $reg, $save = true): bool
    {
        try {
            $reg->class_type = $this->data['class_type'];
            $reg->class_id = $this->data['class_id'];
            $reg->file_name = $this->data['filename'];
            $reg->mime_type = $this->data['mime_type'];
            $reg->file_id = $this->data['file_id'];
            $reg->bucket_id = $this->data['bucket_id'];
            $reg->order = $this->data['order'];

            if ($save) {
                $reg->save();
            } else {
                $reg->update();
            }
            return true;
        } catch (Exception $exception) {
            return false;
        }
    }

    /**
     * @throws AppwriteException
     */
    public function truncate(): bool
    {
        Storage::truncate();
        return true;
    }

    public function getThumbAttribute(string $class_type, int|string $class_id, string $defaultImage = "default_product.webp"): string
    {
        $url = '';

        try {
            // 1. Intenta obtener la URL del archivo específico del tenant.
            // Nos aseguramos de que el tenant existe para evitar errores.
            if (tenancy()->tenant) {
                $url = $this->hasFirstFile($class_type, $class_id, tenancy()->tenant->id);
            }

            // 2. Si no se encontró una URL para el tenant, intenta obtener la imagen por defecto del almacenamiento central.
            if (empty($url)) {
                $url = $this->hasFirstFileForName($defaultImage, "", -1, true, "central");
            }
        } catch (Exception $exception) {
            // Si ocurre cualquier excepción (ej. problema de conexión con el storage),
            // se registra para depuración y se continúa para devolver el asset local.
            \Illuminate\Support\Facades\Log::warning(
                "Error al obtener imagen desde el storage para {$class_type}:{$class_id}. Fallback a asset local. Error: " . $exception->getMessage()
            );
        }

        // 3. Si después de todos los intentos la URL sigue vacía, devuelve el asset local como último recurso.
        if (empty($url)) {
            return asset($defaultImage);
        }
        return $url;
    }
}
