<?php

namespace App\Http\Controllers;

use App\Models\DatabaseBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process; // Para ejecutar comandos de forma segura
use Illuminate\Support\Facades\Storage; // Para manejar archivos de backup
use Illuminate\Support\Facades\Log;     // Para registrar eventos y errores
use Illuminate\Support\Facades\DB;      // Para obtener detalles de conexión y terminar conexiones
use Illuminate\Support\Str;             // Para generar nombres de archivo
use Carbon\Carbon;                      // Para timestamps en nombres de archivo
use Symfony\Component\Process\Exception\ProcessFailedException;
use Throwable;                          // Para capturar excepciones generales

class BackupDatabaseController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth:sanctum')->only(['store', 'index', 'update', 'destroy']);
    }

    public function close(Request $request)
    {
        $this->authorizeSuperAdmin();
        $validated = $request->validate([
            'database_name' => 'required|string', // Validación básica del nombre
            'connection' => 'nullable|string' // Opcional: especificar conexión si no es la default de tenant
        ]);

        $dbName = $validated['database_name'];
        try {
            DB::statement("
                SELECT pg_terminate_backend(pid)
                FROM pg_stat_activity
                WHERE datname = ?
                AND pid <> pg_backend_pid()
            ", [$dbName]);

            return response()->json(['message' => 'Conexiones terminadas con éxito.', 'database_name' => $dbName]);
        } catch (\Exception $e) {
            Log::error("Error al intentar terminar conexiones a la base de datos {$dbName}: " . $e->getMessage());
            return response()->json(['error' => 'Falló el proceso de cierre de conexiones.', 'details' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        // Devuelto todos los backup de la base de datos
        try {
            $backups = DatabaseBackup::all();
            return response()->json(['data' => $backups]);
        }catch (\Exception $e){
            Log::error("Error al devolver los backup de la base de datos");
            return response()->json(['error' => 'Error al devolver los backup de la base de datos'], 500);
        }
    }

    public function download(Request $request)
    {
        $this->authorizeSuperAdmin();
        $id = $request->input("id", 0);
        try {
            $backup = DatabaseBackup::find($id);
            if ($backup != null) {
                return Storage::download($backup->file_path);
                 //return response()->download($backup->file_path);
            }
            return response()->json(['error' => 'Backup no encontrado'], 404);
        }catch (\Exception $e){
            Log::error("Error al descargar el backup de la base de datos. ".$e->getMessage());
            return response()->json(['error' => 'Error al descargar el backup de la base de datos'], 500);
        }
    }
    public function destroy(Request $request)
    {
        $this->authorizeSuperAdmin();
        $id = $request->input("id", 0);
        try {
            $backup = DatabaseBackup::find($id);
            if ($backup==null) {
                return response()->json(['error' => 'Backup no encontrado'], 404);
            }
            Storage::delete($backup->file_path);
            $backup->delete();
            return response()->json(['message' => 'Backup eliminado con éxito']);
        }catch (\Exception $e){
            Log::error("Error al eliminar el backup de la base de datos");
            return response()->json(['error' => 'Error al eliminar el backup de la base de datos'], 500);
        }
    }

    /**
     * Realiza un respaldo de la base de datos especificada.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function backup(Request $request)
    {
        $this->authorizeSuperAdmin();
        $valid = $request->validate([
            'database_name' => 'required|string', // Validación básica del nombre
            'connection' => 'nullable|string' // Opcional: especificar conexión si no es la default de tenant
        ]);
        $dbName = $valid['database_name'];
        // Determinar la conexión a usar (podría ser la central o una específica de tenant si tienes varias configs)
        // Asumiremos que usas la conexión 'pgsql' por defecto o una específica para tenants
        $connectionName = $valid['connection'] ?? config('database.default'); // O tu conexión por defecto para tenants


        $response = $this->backupLogic($dbName, $request->user()->id, $connectionName);

        $code = 200;
        if(isset($response['error'])){
            $code = 500;
        }

        return response()->json($response, $code);
    }

    public function backupLogic($dbName, $user_id, $connectionName=null) :array
    {
        $connectionName = $connectionName ?? config('database.default');
        $config = $this->getDbConfig($connectionName);

        if (!$config || $config['driver'] !== 'pgsql') {
            return ['error' => 'Configuración de conexión PostgreSQL no encontrada o inválida.'];
        }

        // Crear directorio de backups si no existe
        $backupDisk = 'local'; // Puedes usar otro disco configurado en filesystems.php (ej: 's3')
        $backupPath = 'backups/' . $dbName; // Carpeta específica para los backups de esta BD
        Storage::disk($backupDisk)->makeDirectory($backupPath);

        $filename = $dbName . '_' . Carbon::now()->format('Ymd_His') . '.sql'; // Nombre del archivo de backup
        $relativeFilePath = $backupPath . '/' . $filename; // Ruta relativa al disco
        $fullPath = Storage::disk($backupDisk)->path($backupPath . '/' . $filename); // Ruta completa en el servidor

        // Construir el comando pg_dump
        // Usamos --no-password para evitar que pida contraseña interactivamente
        // La contraseña se pasa a través de la variable de entorno PGPASSWORD
        $command = [
            'pg_dump',
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            '--username=' . $config['username'],
            '--dbname=' . $dbName,
            '--file=' . $fullPath, // Guardar directamente en el archivo
            '--format=p',         // Formato SQL plano (más fácil para restaurar con psql)
            '--no-password',      // No pedir contraseña
            // '--clean',         // Opcional: Añadir comandos DROP antes de CREATE
            // '--if-exists',     // Opcional: Usar DROP ... IF EXISTS
        ];

        $backup = new DatabaseBackup();
        try {
            Log::info("Iniciando backup para la base de datos: {$dbName} en {$fullPath}");

            // Establecer la variable de entorno PGPASSWORD
            $process = Process::env(['PGPASSWORD' => $config['password']])
                              ->run($command);

            if (!$process->successful()) {
                throw new ProcessFailedException($process);
            }
            Log::info("Backup completado exitosamente para: {$dbName}. Archivo: {$fullPath}");
            $backup->database_name = $dbName;
            $backup->connection_name = $connectionName;
            $backup->disk = $backupDisk;
            $backup->file_path = $relativeFilePath;
            $backup->file_size = 0;
            $backup->status = 'success';
            $backup->message = 'Backup realizado con éxito.';
            $backup->initiated_by_user_id = $user_id;
            $backup->save();

            return [
                'message' => 'Backup realizado con éxito.',
                'database_name' => $dbName,
                'backup_file' => $backupPath . '/' . $filename, // Ruta relativa al disco
                'disk' => $backupDisk,
            ];

        } catch (ProcessFailedException $e) {
            $backup->database_name = $dbName;
            $backup->connection_name = $connectionName;
            $backup->disk = $backupDisk;
            $backup->file_path = $fullPath;
            $backup->file_size = 0;
            $backup->status = 'failed';
            $backup->message = "Error durante el backup de {$dbName}: " . $e->getMessage() . " output".$e->getProcess()->getErrorOutput();
            $backup->initiated_by_user_id = $user_id;
            $backup->save();
            Log::error("Error durante el backup de {$dbName}: " . $e->getMessage(), ['output' => $e->getProcess()->getErrorOutput()]);
            // Limpiar archivo incompleto si existe
            if (Storage::disk($backupDisk)->exists($backupPath . '/' . $filename)) {
                Storage::disk($backupDisk)->delete($backupPath . '/' . $filename);
            }
            return ['error' => 'Falló el proceso de backup.', 'details' => $e->getProcess()->getErrorOutput()];
        } catch (Throwable $e) {
            Log::error("Error inesperado durante el backup de {$dbName}: " . $e->getMessage());
             // Limpiar archivo incompleto si existe
            if (Storage::disk($backupDisk)->exists($backupPath . '/' . $filename)) {
                Storage::disk($backupDisk)->delete($backupPath . '/' . $filename);
            }
            return ['error' => 'Error inesperado durante el backup.'];
        }
    }

    /**
     * Restaura una base de datos desde un archivo de backup especificado.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore(Request $request)
    {
        $this->authorizeSuperAdmin();
        $id = $request->input("id", 0);
        $validated = DatabaseBackup::find($id);
        if ($validated==null) {
            return response()->json(['error' => 'Backup no encontrado'], 404);
        }

        $dbName = $validated->database_name;
        $backupFileRelativePath = $validated->file_path; // /var/www/html/storage/app/private/backups/Tenant36fe43c4-b55b-41e6-a234-15aef0fa62e4/Tenant36fe43c4-b55b-41e6-a234-15aef0fa62e4_20250502_021403.sql
        $connectionName = $validated->connection_name ?? config('database.default');
        $backupDisk = $validated->disk ?? 'local'; // Usar el mismo disco que en backup

        $config = $this->getDbConfig($connectionName);

        if (!$config || $config['driver'] !== 'pgsql') {
            return response()->json(['error' => 'Configuración de conexión PostgreSQL no encontrada o inválida.'], 400);
        }

        // Verificar que el archivo de backup existe
        if (!Storage::disk($backupDisk)->exists($backupFileRelativePath)) {
            return response()->json(['error' => "El archivo de backup '{$backupFileRelativePath}' no existe en el disco '{$backupDisk}'."], 404);
        }

        $fullBackupPath = Storage::disk($backupDisk)->path($backupFileRelativePath);

        try {
            Log::info("Iniciando restauración para la base de datos: {$dbName} desde {$fullBackupPath}");

            // 1. Terminar conexiones existentes a la base de datos (¡CUIDADO!)
            // Esto es necesario porque psql no puede restaurar si hay conexiones activas.
            // Asegúrate de que esto no interrumpa procesos críticos.
            // Usamos la conexión central para ejecutar este comando administrativo.
            $centralConnection = DB::connection(config('database.default')); // O la conexión que tenga permisos
            try {
                 // Comprobar si la base de datos existe antes de intentar terminar conexiones
                 $dbExists = $centralConnection->select("SELECT 1 FROM pg_database WHERE datname = ?", [$dbName]);
                 if (!empty($dbExists)) {
                    Log::warning("Terminando conexiones existentes a la base de datos: {$dbName}");
                    $centralConnection->statement(
                        "SELECT pg_terminate_backend(pid) FROM pg_stat_activity WHERE datname = ? AND pid <> pg_backend_pid()",
                        [$dbName]
                    );
                 } else {
                    Log::info("La base de datos {$dbName} no existe, no se terminan conexiones.");
                 }

            } catch (Throwable $e) {
                // Puede fallar si la BD no existe o por permisos, pero intentamos continuar
                Log::warning("No se pudieron terminar las conexiones a {$dbName} (puede ser normal si no existía): " . $e->getMessage());
            }

            // 2. Opcional: Dropear y Recrear la base de datos (si el backup no lo hace con --clean)
            // Esto asegura un estado limpio. Requiere permisos adecuados.
            try {
                Log::info("Intentando dropear la base de datos (si existe): {$dbName}");
                $centralConnection->statement("DROP DATABASE IF EXISTS \"{$dbName}\""); // Usar comillas por si tiene caracteres especiales
                Log::info("Intentando crear la base de datos: {$dbName}");
                $centralConnection->statement("CREATE DATABASE \"{$dbName}\"");
                 // Opcional: Asignar propietario si es necesario
                 // $centralConnection->statement("ALTER DATABASE \"{$dbName}\" OWNER TO {$config['username']}");
            } catch (Throwable $e) {
                 Log::error("Error al dropear/crear la base de datos {$dbName}: " . $e->getMessage());
                 return response()->json(['error' => 'Error al preparar la base de datos para la restauración.'], 500);
            }


            // 3. Ejecutar psql para restaurar desde el archivo
            // Usamos la variable de entorno PGPASSWORD

            // Construimos un comando shell que usa 'grep' para filtrar y luego lo pasa a 'psql'
            $filterCommand = sprintf(
                'grep -v "SET transaction_timeout" %s | psql --host=%s --port=%s --username=%s --dbname=%s --no-password --quiet --set ON_ERROR_STOP=1',
                escapeshellarg($fullBackupPath), // Ruta al archivo SQL (escapada)
                escapeshellarg($config['host']),
                escapeshellarg($config['port']),
                escapeshellarg($config['username']),
                escapeshellarg($dbName)
            );

            $command = [
                'psql',
                '--host=' . $config['host'],
                '--port=' . $config['port'],
                '--username=' . $config['username'],
                '--dbname=' . $dbName,
                '--file=' . $fullBackupPath, // Leer desde el archivo
                '--no-password',
                '--quiet',                   // Suprimir mensajes informativos de psql
                '--set', 'ON_ERROR_STOP=1'   // Detener si ocurre un error
            ];

            $process = Process::env(['PGPASSWORD' => $config['password']])
                              ->run($filterCommand);

            if (!$process->successful()) {
                // Obtener el error del ProcessResult
                $errorOutput = $process->errorOutput();
                $exitCode = $process->exitCode();

                // Registrar el error específico de la restauración
                Log::error("Falló el proceso psql durante la restauración de {$dbName}", [
                    'output' => $process->output(), // Salida estándar (puede tener pistas)
                    'error_output' => $errorOutput,
                    'exit_code' => $exitCode
                ]);

                // Devolver respuesta de error
                return response()->json([
                    'error' => 'Falló el proceso de restauración (psql).',
                    'details' => $errorOutput
                ], 500);
                // throw new ProcessFailedException($process);
            }

            Log::info("Restauración completada exitosamente para: {$dbName} desde {$backupFileRelativePath}");

            return response()->json([
                'message' => 'Restauración realizada con éxito.',
                'database_name' => $dbName,
                'backup_file' => $backupFileRelativePath,
            ]);

        }  catch (Throwable $e) {
            Log::error("Error inesperado durante la restauración de {$dbName}: " . $e->getMessage(), [
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString() // Útil para depurar errores complejos
            ]);
            return response()->json(['error' => 'Error inesperado durante la restauración.'], 500);
        }
    }

    /**
     * Obtiene la configuración de la base de datos para una conexión dada.
     *
     * @param string $connectionName
     * @return array|null
     */
    private function getDbConfig(string $connectionName): ?array
    {
        $config = config("database.connections.{$connectionName}");

        // Asegurarse de que tenemos todos los datos necesarios
        if (
            !$config ||
            empty($config['driver']) ||
            empty($config['host']) ||
            empty($config['port']) ||
            empty($config['database']) || // Aunque no lo usemos directamente aquí, es parte de una config válida
            empty($config['username']) ||
            !isset($config['password']) // La contraseña puede ser string vacío
        ) {
            Log::error("Configuración incompleta para la conexión de base de datos: {$connectionName}");
            return null;
        }

        return $config;
    }
}
