<?php

namespace App\Http\Controllers\Central;


use App\Enums\Ask;
use App\Enums\EmailData;
use App\Enums\Role;
use App\Enums\Status;
use App\Enums\UserAdminTenant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\TenantRequest;
use App\Jobs\StoreTenantJob;
use App\Jobs\UpdateTenantMigrationsJob;
use App\Models\Branch;
use App\Models\ResponsibleContact;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Services\EmailMicroservice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    /**
     * @throws \Exception
     */
    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth:sanctum')->only(['store', 'index', 'update', 'destroy']);
        $this->middleware('2fa.verify')->only("destroy");
    }

    private function createUserSuperAdmin(Request $request, string $domain)
    {
        $user = TenantUser::where("email", UserAdminTenant::EMAIL)->first();
        if($user==null){
            $user = TenantUser::create([
                'id' => UserAdminTenant::ID,
                'name' => UserAdminTenant::NAME,
                'email' => UserAdminTenant::EMAIL,
                'phone' => UserAdminTenant::PHONE,
                'username' => UserAdminTenant::USERNAME,
                'email_verified_at' => now(),
                'password' => bcrypt(UserAdminTenant::PASSWORD),
                // 'branch_id' => Branch::first()->id,
                'status' => 'ACTIVE',
                'country_code' => UserAdminTenant::COUNTRY_CODE,
                // 'is_guest' => Ask::NO
            ]);
            $user->assignRole(Role::ADMIN);
            return true;
        }
        return false;

    }

    public function generateTokenSession()
    {
        $user = TenantUser::where("email", UserAdminTenant::EMAIL)->first();
        $token = Str::random(60);
        $key = "login_token:".$token;
        $expiresAt = 5*60; // 5 min
        $data = [
            'user_id' => $user->id,
        ];
        Redis::setex($key, $expiresAt, json_encode($data));
        return $token;
    }

    public function access(Request $request, string $id)
    {
        try{
            $tenant = Tenant::find($id);

            $token = $tenant->run(function () use ($tenant, $request) {
                $this->createUserSuperAdmin($request, $tenant->domains[0]->domain);
                return $this->generateTokenSession();
            });
            return response()->json(['message' => 'Operación exitosa', 'data' => $token]);
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['error' => 'Ah ocurrido un error', 'message' => $exception], 500);
        }

    }

    public function maintenanceMode(string $id, string $mode)
    {
        // mode = true para activar el modo de mantenimiento
        // mode = false para desactivar el modo de mantenimiento
        $this->authorizeSuperAdmin();
        try{
            $row = Tenant::find($id);
            if($mode==='on'){
                $row->putDownForMaintenance();
            }else{
                $row->update(['maintenance_mode' => null]);
            }
            return response()->json(['message' => 'Operación exitosa']);
        }catch (\Exception $e){
            Log::error($e);
            return response()->json(['error' => 'Ah ocurrido un error', 'message' => $e], 500);
        }

    }

    public function maintenanceModeAll(Request $request, string $mode)
    {
        // mode = true para activar el modo de mantenimiento
        // mode = false para desactivar el modo de mantenimiento
        $this->authorizeSuperAdmin();
        try{
            $tenants = $request->input("tenants", []);
            foreach ($tenants as $id) {
                $row = Tenant::find($id);
                if ($mode === 'on') {
                    $row->putDownForMaintenance();
                } else {
                    $row->update(['maintenance_mode' => null]);
                }
            }
            return response()->json(['message' => 'Operación exitosa']);
        }catch (\Exception $e){
            Log::error($e);
            return response()->json(['error' => 'Ah ocurrido un error', 'message' => $e], 500);
        }

    }

    public function changeDomain(Request $request, string $id)
    {
        $this->authorizeSuperAdmin();
        try{
            $domain = $request->input("subdomain");
            $tenant = Tenant::find($id);
            if($tenant && $domain){
                $tenant->domains()->update(['domain' => $domain]);

                // enviamos el email
                $emailRequest = new Request();
                $controller = new SendEmailController(new EmailMicroservice());
                $controller->getTemplate('changeSubdomain');
                $vars = $controller->getVarsTemplate();
                $emailData = new EmailData();
                $usersAdmin = $tenant->run(function (){
                    $users = TenantUser::where("email", "!=", UserAdminTenant::EMAIL)->get();
                    $usersAdmin = [];
                    foreach ($users as $user) {
                        if($user->hasRole("Admin")){
                            $usersAdmin[] = $user;
                        }
                    }
                    return $usersAdmin;
                });

                foreach ($usersAdmin as $user){
                    $email = $user->email;
                    $username = $user->username;
                    if(isset($vars['data']) && !empty($email) && !empty($username)) {
                        $vars = json_decode($vars['data'], true);
                        $vars = $controller->setVars($vars, [
                            "username" => $username,
                            "subdomain" => $emailData->constructURL($domain),
                            "email_support" => $emailData->emailSupport,
                            "faq" => $emailData->faq,
                            "company" => $emailData->company,
                        ]);
                    }
                    $emailRequest->merge([
                        'to' => $email,
                        'subject'=> "{{ .Company }}: Accede a tu Panel de Control en un Nuevo Hogar",
                        'env' => $emailData->env,
                        'vars' => json_encode($vars),
                    ]);
                    $controller->sendEmail($emailRequest); // envia un correo
                }


                return response()->json(['message' => 'Operación exitosa']);
            }
            return response()->json(['error' => 'Tenant no encontrado'], 404);
        }catch (\Exception $e){
            Log::error($e);
            return response()->json(['error' => 'Error al cambiar el domain del tenant', 'message' => $e], 500);
        }
    }

    public function sendCredentials(Request $request, string $id)
    {
        $this->authorizeSuperAdmin();
        try{
            $tenant = Tenant::find($id);
            if($tenant){
                $domain = $tenant->domains[0]->domain;
                // enviamos el email
                $controller = new SendEmailController(new EmailMicroservice());
                $emailRequest = new Request();
                $emailData = new EmailData();
                $password = UtilsController::generateTemporaryPassword();
                $user = $tenant->run(function () use ($password){
                    $users = TenantUser::where("email", "!=", UserAdminTenant::EMAIL)->get();
                    $usersAdmin = null;
                    foreach ($users as $user) {
                        if($user->hasRole("Admin")){
                            $user->password = bcrypt($password);
                            $user->update();
                            $usersAdmin = $user;
                            break;
                        }
                    }
                    return $usersAdmin;
                });
                $emailRequest->merge([
                    'domain' => $emailData->constructURL($domain),
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => $password,
                ]);
                $controller->credentials($emailRequest);


                return response()->json(['message' => 'Operación exitosa']);
            }
            return response()->json(['error' => 'Tenant no encontrado'], 404);
        }catch (\Exception $e){
            Log::error($e);
            return response()->json(['error' => 'Error al restablecer y enviar las credenciales del tenant', 'message' => $e], 500);
        }
    }


    public function updateMigrate(Request $request)
    {
        $this->authorizeSuperAdmin();
        $tenants = $request->input("tenants", []);


        if (empty($tenants)) {
            return response()->json(['message' => 'No se proporcionaron tenants para migrar.'], 400);
        }

        // Despachar el Job
        UpdateTenantMigrationsJob::dispatch($tenants);

        return response()->json(['message' => 'La actualización de migraciones para los tenants ha sido encolada.']);
    }

    public function index()
    {
        $this->authorizeSuperAdmin();
        try{
            $rows = Tenant::with(['tenancyCompany.company', 'domains', 'tenancyCompany.company.country', 'tenancyCompany.company.state', 'tenancyCompany.company.city'])->get();
            return response()->json($rows);
        }catch (\Exception $e){
            Log::error($e);
            return response()->json(['error' => 'Error al obtener los tenants', 'message' => $e], 500);
        }
    }

    public function show($id)
    {
        $this->authorizeSuperAdmin();
        return response()->json(['message' => 'Tenant show', 'id' => $id]);
    }

    public function store(TenantRequest $request)
    {
        $this->authorizeSuperAdmin();
//        dd($request);

        // Despachar el Job
        // StoreTenantJob::dispatch($request)->onConnection('central');
        StoreTenantJob::dispatch($request);
        return response()->json(['message' => 'Tenant store en cola'], 201);
    }

    public function update($id)
    {
        $this->authorizeSuperAdmin();
        return response()->json(['message' => 'Tenant update', 'id' => $id]);
    }

    public function destroy($id)
    {
        $this->authorizeSuperAdmin();
        $tenant = Tenant::find($id);

        $databaseName = $tenant->tenancy_db_name;
        try {
            DB::statement("
                SELECT pg_terminate_backend(pid)
                FROM pg_stat_activity
                WHERE datname = ?
                AND pid <> pg_backend_pid()
            ", [$databaseName]);
        } catch (\Exception $e) {
            Log::error("Error al intentar terminar conexiones a la base de datos {$databaseName}: " . $e->getMessage());
        }
        $tenant->tenancyCompany->company->delete(); // eliminamos la compañía
        $tenant->tenancyCompany->forceDelete(); // eliminamos la tabla pivot
        $tenant->delete();

        return response()->json(['message' => 'Tenant y su base de datos eliminados']);
    }

    public function changeStatus(string $tenant, string $status): \Illuminate\Http\JsonResponse
    {
        $tenant = Tenant::find($tenant);
//        SubscriptionController::$company = $tenant->tenancyCompany->company;
//        SubscriptionController::changeStatusStatic($status);

        return response()->json(['message' => 'Operación exitosa']);
    }

    public function contacts(string $tenant): \Illuminate\Http\JsonResponse
    {
        $contacts = ResponsibleContact::where("tenant_id", $tenant)->first();
        return response()->json(['data' => $contacts]);
    }
}
