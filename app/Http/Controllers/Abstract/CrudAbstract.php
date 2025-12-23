<?php

namespace App\Http\Controllers\Abstract;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\PaginateRequest;
use App\Models\Branch;
use Appwrite\AppwriteException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * Clase abstracta base para controladores CRUD.
 * Proporciona una estructura y métodos comunes para operaciones CRUD,
 * manejo de paginación, carga de archivos y gestión de excepciones.
 */
abstract class CrudAbstract extends Controller
{
    /**
     * Array para filtros de consulta.
     * @var array
     */
    public array $filter = [];

    /**
     * Almacena una colección de resultados (ej. de un listado).
     * @var mixed
     */
    public mixed $rows = [];

    /**
     * Almacena un único resultado (ej. de una creación, actualización o vista individual).
     * @var mixed|null
     */
    public mixed $row = null;

    /**
     * La instancia de la solicitud HTTP actual.
     * @var mixed|null
     */
    public mixed $request;

    /**
     * Constructor de la clase CrudAbstract.
     * Inicializa el controlador padre.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Maneja la lógica de paginación para una consulta.
     *
     * @param PaginateRequest $request La solicitud con los parámetros de paginación.
     * @param callable $callback La función que ejecuta la consulta y devuelve los datos.
     *                           Recibe: $orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests.
     * @return mixed El resultado del callback (generalmente una colección paginada).
     * @throws HttpExceptionInterface
     */
    protected function paginate(PaginateRequest $request, callable $callback)
    {
        // Esta es una forma de usar el tryCatch mejorado aquí también
        return $this->tryCatch(function () use ($request, $callback) {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);
            $this->rows = $callback($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests);
            return $this->rows;
        }, 422); // Puedes mantener 422 como default para errores de paginación si es específico
    }

    /**
     * Obtiene el ID de la sucursal por defecto del sitio.
     *
     * @return mixed El ID de la sucursal por defecto, o null si no está configurado.
     */
    public function getDefaultBranchId(): mixed
    {
        $branchId = SettingController::get('site', 'site_default_branch');
        if($branchId == 1){
            $branch = Branch::first();
            SettingController::set("site", 'site_default_branch', $branch->id);
            $branchId = $branch->id;
        }
        return $branchId;
    }

    /**
     * Obtiene el ID de la sucursal para un usuario específico.
     * Si el usuario no tiene una sucursal asignada, intenta asignar y guardar la sucursal por defecto.
     *
     * @param string $userId El ID del usuario.
     * @return mixed El ID de la sucursal del usuario, el ID de la sucursal por defecto si se asignó, o null.
     */
    public function getBranchId(string $userId)
    {
        $branchId = SettingController::get("user.$userId", 'branch_id');
        if (empty($branchId)){
            $branchId = $this->getDefaultBranchId();

            if($branchId == 1){
                $branch = Branch::first();
                SettingController::set("user.$userId", 'branch_id', $branch->id);
            }

            $branchId = SettingController::set("user.$userId", 'branch_id', $branchId);
        }
        return $branchId;
    }

    protected StorageController|null $manager = null;

    protected function initManager(): ?StorageController
    {
        if($this->manager == null){
            $this->manager = new StorageController();
        }
        return $this->manager;
    }

    /**
     * Sube un archivo (generalmente una imagen) asociado a una entidad.
     *
     * @param string $class_name El nombre de la clase de la entidad (usado para la ruta de almacenamiento).
     * @param mixed $file El nombre del campo del archivo en la request (si $typeFile es 'File'),
     *                    o una instancia de UploadedFile/ruta al archivo.
     * @param int|string $id El ID de la entidad a la que se asocia el archivo.
     * @param string $typeFile Tipo de archivo ('File' para obtener de la request, u otro para pasar directamente).
     * @return void
     * @throws AppwriteException Si ocurre un error durante la carga con Appwrite (si StorageController la usa).
     */
    protected function upload(string $class_name, mixed $file, int|string $id, string $typeFile = 'File'): void
    {
        if($this->manager == null){
            $this->manager = new StorageController();
        }
        $manager = $this->manager;
        if($typeFile=='File'){
            if($this->request->hasFile($file)){
                $manager->alwaysSaveAnImage($class_name, $id, $this->request->file($file));
            }else{
                Log::error("ARCHIVO NO ENCONTRADO");
            }
        }else{
            $manager->alwaysSaveAnImage($class_name, $id, $file, $typeFile);
        }

    }

    /**
     * Valida una imagen según las reglas de tamaño y dimensiones.
     *
     * @param string $fileFieldName El nombre del campo del archivo en la request.
     * @param array $rules Reglas de validación. Ej: ['max_size' => 2048, '
     *                      - 'max_width': ancho máximo en píxeles.
     *                      - 'max_height': alto máximo en píxeles.
     *                      - 'width': ancho exacto en píxeles.
     *                      - 'height': alto exacto en píxeles.
     * @return array Un array de errores. Si está vacío, la validación fue exitosa.
     */
    protected function validateImage(string $fileFieldName, array $rules): array
    {
        $errors = [];

        if (!$this->request->hasFile($fileFieldName) || !$this->request->file($fileFieldName)->isValid()) {
            $errors[$fileFieldName] = Lang::get('validation.uploaded', ['attribute' => $fileFieldName]);
            return $errors;
        }

        $file = $this->request->file($fileFieldName);

        // 1. Validar tamaño (size)
        if (isset($rules['max_size'])) {
            if (($file->getSize() / 1024) > $rules['max_size']) {
                $errors['size'] = Lang::get('validation.max.file', ['attribute' => $fileFieldName, 'max' => $rules['max_size']]);
            }
        }

        // 2. Validar dimensiones
        if (isset($rules['max_width']) || isset($rules['max_height']) || isset($rules['width']) || isset($rules['height'])) {
            [$width, $height] = getimagesize($file->getRealPath());
            // Validar dimensiones máximas


            // Validar dimensiones exactas
            if ((isset($rules['width']) && $width != $rules['width']) || (isset($rules['height']) && $height != $rules['height'])) {
                // Nota: Laravel no tiene una traducción por defecto para dimensiones exactas fuera de la regla 'dimensions'.
                // Se recomienda añadir una clave personalizada en tus archivos de idioma, por ejemplo: 'validation.dimensions_exact'.
                $errors['dimensions_exact'] = "El campo $fileFieldName debe tener unas dimensiones de " . ($rules['width'] ?? '*') . "x" . ($rules['height'] ?? '*') . " píxeles.";
            }
        }

        return $errors;
    }

    protected function deleteFile(string $class_name, int $id): bool
    {
        if($this->manager == null){
            $this->manager = new StorageController();
        }
        $manager = $this->manager;
        return $manager->alwaysDeleteAnImage($class_name, $id);
    }

    /**
     * Ejecuta un callback y maneja las excepciones de forma centralizada.
     * Si la excepción es una HttpExceptionInterface (ej. abort(404)), se relanza tal cual.
     * Para otras excepciones, intenta usar su código si es un código de estado HTTP válido,
     * de lo contrario, usa el $defaultStatusCode.
     *
     * @param callable $callback La función a ejecutar.
     * @param int $defaultStatusCode El código de estado HTTP por defecto para excepciones no manejadas (por defecto 500).
     * @return mixed El resultado del callback.
     * @throws HttpExceptionInterface| \RuntimeException Relanza la excepción original si es HttpExceptionInterface,
     *                                                  o una nueva RuntimeException con el código de estado determinado.
     */
    public function tryCatch(callable $callback, int $defaultStatusCode = 500, $isRollback = false)
    {
        try {
            return $callback();
        } catch (HttpExceptionInterface $e) {
            if ($isRollback){
                DB::rollBack();
            }
            // Si ya es una excepción HTTP (ej. abort(403), NotFoundHttpException),
            // regístrala y relánzala para que Laravel la maneje correctamente.
            Log::error('HttpException en tryCatch: ' . $e->getMessage(), [
                'status_code' => $e->getStatusCode(),
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                // No incluyas el objeto $e completo en el contexto del log por defecto
                // a menos que sepas que es seguro y no contiene demasiada información.
            ]);
            throw $e;
        } catch (\Throwable $e) { // Captura cualquier otra excepción o error.
            if ($isRollback){
                DB::rollBack();
            }
            Log::error('Excepción no controlada en tryCatch: ' . $e->getMessage(), [
                'exception_class' => get_class($e),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(), // Útil para depuración
            ]);

            $statusCode = $defaultStatusCode;
            $message = $e->getMessage();

            // Intenta obtener un código de estado HTTP válido de la excepción original.
            if (method_exists($e, 'getCode')) {
                $code = $e->getCode();
                if (is_int($code) && $code >= 400 && $code < 600) {
                    $statusCode = $code;
                }
            }
            // Relanza una excepción genérica con el mensaje y código de estado apropiados.
            // Laravel convertirá esto en una respuesta JSON si la solicitud lo espera.
            throw new \RuntimeException($message, $statusCode, $e);
        }
    }

    /**
     * Devuelve una respuesta JSON para una colección de recursos.
     * Envuelve los datos en una clave 'data' por convención.
     *
     * @return JsonResponse
     */
    protected function resources()
    {
        return response()->json(['data' => $this->rows]);
    }

    /**
     * Devuelve una respuesta JSON para un recurso individual.
     * Envuelve el dato en una clave 'data' por convención.
     *
     * @return JsonResponse
     */
    protected function resource()
    {
        return response()->json(['data' => $this->row]);
    }


    /**
     * Lógica para actualizar un recurso existente.
     * Se espera que `$this->row` contenga la instancia del modelo a actualizar
     * y `$this->request` la solicitud con los datos validados.
     *
     * @return mixed El recurso actualizado.
     * @throws HttpExceptionInterface Si la validación falla (ValidationException) u ocurre otro error HTTP.
     * @throws \RuntimeException Para otras excepciones no controladas.
     */
    public function updateLogic()
    {
         return $this->tryCatch(function() {
             $this->row->update($this->request->validated());
             return $this->row; // O lo que sea que updateLogic deba devolver
         }, 500, true);
        // return tap($this->row)->update($this->request->validated());
    }

    /**
     * Método abstracto para la lógica de listar recursos.
     * Las clases hijas deben implementar este método para definir cómo se obtienen los datos.
     * Se espera que este método pueble `$this->rows`.
     *
     * @return mixed Generalmente una colección de modelos o datos para la respuesta.
     */
    abstract public function listLogic();

    /**
     * Lógica para eliminar un recurso.
     * Se espera que `$this->row` contenga la instancia del modelo a eliminar.
     *
     * @return void No devuelve contenido explícito, pero puede lanzar excepciones.
     * @throws HttpExceptionInterface Si ocurre un error HTTP.
     * @throws \RuntimeException Para otras excepciones no controladas.
     */
    public function deleteLogic()
    {
        $this->tryCatch(function (){
            $this->row->delete();
        }, 500, true);
        // Considera devolver una respuesta estándar, ej. un 204 No Content.
        // return response()->json(null, 204);
    }

    /**
     * Método abstracto para la lógica de crear (almacenar) un nuevo recurso.
     * Las clases hijas deben implementar este método.
     * Se espera que este método pueble `$this->row` con el recurso creado.
     *
     * @return mixed Generalmente, el modelo creado o datos para la respuesta.
     */
    abstract public function storeLogic();

    /**
     * Ejecuta un callback principal, permitiendo la configuración previa de propiedades de la clase
     * a través de un array de parámetros, y devuelve una respuesta JSON.
     *
     * Este método primero configura propiedades de la instancia (`request`, `row`, `rows`, `filter`)
     * si se proporcionan en el array `$params`. Luego, ejecuta el `$callback` proporcionado.
     * Si se especifica un `success_status_code` en `$params` (ej. 204), se devuelve
     * una respuesta con ese código y cuerpo nulo. De lo contrario, el resultado del callback
     * se asigna a `$this->rows` y se devuelve una respuesta JSON formateada por `resources()`.
     *
     * @param callable $callback La función principal (closure o callable) a ejecutar.
     *                           Su resultado se usará para `$this->rows` a menos que se especifique un `success_status_code`.
     * @param array $params Un array asociativo opcional para configurar la instancia y el comportamiento.
     *                      Claves permitidas y su efecto:
     *                      - 'request': Se asigna a `$this->request`.
     *                      - 'row': Se asigna a `$this->row`.
     *                      - 'rows': Valor inicial para `$this->rows`.
     *                      - 'filter': Se asigna a `$this->filter`.
     *                      - 'success_status_code': (int) Si está presente y es, por ejemplo, 204,
     *                                               se devolverá una respuesta con este código y cuerpo nulo,
     *                                               ignorando el resultado del callback para el cuerpo de la respuesta.
     * @return JsonResponse Una respuesta JSON.
     * @throws HttpExceptionInterface Sí ocurre un error HTTP durante la ejecución del `$callback`
     *                                o al generar la respuesta.
     * @throws \RuntimeException Para otras excepciones no controladas.
     */
    protected function exec(callable $callback, array $params = [])
    {
        // Configurar propiedades de la instancia desde $params
        if (array_key_exists('request', $params)) {
            $this->request = $params['request'];
        }
        if (array_key_exists('row', $params)) {
            $this->row = $params['row'];
        }
        if (array_key_exists('rows', $params)) {
            $this->rows = $params['rows'];
        }
        if (array_key_exists('filter', $params)) {
            $this->filter = $params['filter'];
        }

        return $this->tryCatch(function () use ($callback, $params) {
            $callBackResult = $callback();
            if ( array_key_exists('success_status_code', $params) && $params['success_status_code'] == 204){
                return response()->json(null, 204);
            }

            if (array_key_exists('resource', $params) && $params['resource'] == 'rows'){
                $this->rows = $callBackResult;
                return $this->resources();
            }

            if(!empty($callBackResult)){
                $this->row = $callBackResult;
            }

            if (empty($this->row)){
                return response()->json(null, 204);
            }

            return $this->resource();
        });
    }


    public function parentStore($request)
    {
        return $this->exec(function (){
            return $this->storeLogic();
        }, ['request' => $request]);
    }
    public function parentIndex($request, $row=null)
    {
        return $this->exec(function (){
            return $this->listLogic();
        }, ['request' => $request, 'resource' => 'rows', 'row' => $row]);
    }
    public function parentUpdate($request, $row)
    {
        return $this->exec(function (){
            return $this->updateLogic();
        }, ['request' => $request, 'row' => $row]);
    }
    public function parentShow($row)
    {
        return $this->exec(function () use ($row) {
            return $row;
        }, []);
    }
    public function parentDestroy($request, $row)
    {
        return $this->exec(function (){
            $this->deleteLogic();
        }, ['request' => $request, 'row' => $row, 'success_status_code' => 204]);
    }


    public function whereFilter($query, $requests): void
    {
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
    }
}
