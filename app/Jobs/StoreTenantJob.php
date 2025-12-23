<?php

namespace App\Jobs;

use App\Enums\EmailData;
use App\Enums\UserAdminTenant;
use App\Http\Controllers\Central\SubscriptionController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\SettingController;
use App\Enums\Role;
use App\Enums\Status;
use App\Http\Controllers\UtilsController;
use App\Models\Branch;
use App\Models\Language;
use App\Models\OpeningHour;
use App\Models\ResponsibleContact;
use App\Models\Service;
use App\Models\SiteAdmin;
use App\Models\TenantCompany;
use App\Models\TenantUser;
use App\Models\CoreCompany;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Central\SubscriptionService;
use App\Services\EmailMicroservice;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Models\Domain;

class StoreTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

//    protected $request;
    protected $tenantId;
    protected $companyId;
    protected $dataTest;
    protected $domain;
    protected $companyData;

    protected $user;
    protected $contact;
    protected $advanced;
    protected $address;

    /**
     * Create a new job instance.
     * @throws \Exception
     */
    public function __construct($request)
    {
        //$this->request = $request;
        $this->tenantId = null; // Se asignará después de crear el Tenant
        $this->companyId = null; // Se asignará después de crear la Company
        $this->dataTest = $request->input("dataTest", false);
        // No guardamos el $request completo para evitar problemas de serialización
        $this->domain = $request->input("domain");
        $this->companyData = $request->only(['name', 'email', 'phone', 'dniNif', 'country', 'state', 'city', 'address', 'zip_code', 'status']);
        $this->address = $request->only(['address', 'state', 'city', 'address', 'zip_code']);
        $this->user = $request->only(["contact", "emailAdmin", "phone", "country"]);
        $this->contact = $request->only(['contact', 'email', 'phone']);
        $this->advanced = $request->only(['dataTest', 'testingTime', 'testingPhase']);

        $this->user["password"] = UtilsController::generateTemporaryPassword();
        $this->user["country_code"] = UtilsController::getCountryCodeForIso2("", $this->user["country"]);
    }

    /**
     * Execute the job.
     * @throws \Exception
     */
    public function handle(): void
    {
        $plan = $this->advanced['testingPhase'] ? 'trial' : 'demo';
        $company = CoreCompany::create([
            'name' => $this->companyData['name'],
            'email' => $this->companyData['email'],
            'phone' => $this->companyData['phone'],
            'nif' => $this->companyData['dniNif'],
            'cod_country' => $this->companyData['country'],
            'cod_state' => $this->companyData['state'],
            'city_id' => $this->companyData['city'],
            'address' => $this->companyData['address'],
            'zip_code' => $this->companyData['zip_code'],
        ]);

        // primero creamos el Tenant
        if (empty($this->advanced['testingTime'])){
            $days = 30;
        }else{
            $days = (int) $this->advanced['testingTime'];
            Log::warning("Dias agregados al tiempo de prueba: {$days}");
        }
        $user = User::first();
        $service = Service::where("name", "Gestión de restaurantes")->first();
        $subscriptionService = new SubscriptionService();
        $subscriptionService->createSubscription([
            "company_id" => $company->id,
            "service_id" => $service->id,
            "interval_days" => $days,
            "user_id" => $user->id,
//            "user_id" => 1,
        ], $plan == 'demo', $plan == 'trial');

        $domain = Domain::where(['domain' => $this->domain])->first();
        if ($domain != null) {
            Log::warning('Intento duplicado de crear tenant/company. Ignorando.');
            Redis::publish('tenant-storage', json_encode([
                'error' =>  'El dominio ' .$this->domain . ' ya existe',
            ]));
            return; // No realizar la inserción si ya existe
        }

        $tenant = Tenant::create([
//            'plan' => $this->advanced['testingPhase'] ? 'trial' : 'demo', // trial o demo... Se establece en la tabla services
//            'date_start' => Carbon::now(), // fecha desde cuando se contrató el servicio
//            'date_end' => $dateEnd,
//            'status' => 'ACTIVE',
//            'is_testing' => $this->dataTest,
        ]);
        $tenant->domains()->create(['domain' => $this->domain]);
        Log::info("$tenant");

        // luego creamos la company
        // $company = Company::create($this->companyData);


        // luego creamos el Tenant company (tenant_id, company_id)
        TenantCompany::create([
            'tenant_id' => $tenant->id,
            'company_id' => $company->id,
        ]);

        // Agregamos el contacto en la tabla de contacto
        $contact = ResponsibleContact::create([
            "tenant_id" => $tenant->id,
            "name" => $this->contact["contact"],
            "email" => $this->contact["email"],
            "phone" => $this->contact["phone"],
        ]);

        // CORRER LOS SEEDER
        $tenant->run(function () use ($company, $tenant) {
            // Corro las operaciones al nivel del scope de este tenant
            $this->tenantScope($company, $tenant);

            if ($this->dataTest) {
                FactoryController::tenant();
            }

        });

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

        // enviamos el email con las credenciales
        $controller = new SendEmailController();
        $controller->settings('credentials', [
            [
                'domain' => $controller->emailData->constructURL($this->domain),
                'name' => $this->user['contact'],
                'email' => $this->user['emailAdmin'],
                'password' => $this->user["password"],
            ]
        ],
            [
                'to' => $this->user['emailAdmin'],
                'env' => $controller->emailData->env,
                'subject'=> "¡Bienvenido a tu Panel de Control {$company}! Acceso y Primeros Pasos.",
            ]
        );

//        SubscriptionController::$company = $tenant->tenancyCompany->company;
//        SubscriptionController::onChangeStatusStatic($tenant->tenancyCompany->company->id);

        Log::info("Operación terminada, tenant agregado");
        Redis::publish('tenant-storage', json_encode([
            'tenant' => $tenant,
            'company' => $company,
        ]));

//        Artisan::call('app:sync-databases', [
//            '--tenant' => $tenant->id,
//        ]);
    }

    public function tenantScope($company, $tenant)
    {
        // Registramos la compañia en el setting
        SettingController::set('company', 'company_id', $company->id);
        SettingController::setGroup('company_current', ['company' => $company->toArray()]);

        $language = Language::where("name", "Spanish")->first();

        // Creamos una sucursal
        $branch = Branch::create([
            'name'      => 'Sucursal principal',
            'is_main'   => true,
            'email'     => $company->email,
            'phone'     => $company->phone,
            'latitude'  => null,
            'longitude' => null,
            'cod_country' => $company->cod_country,
            'city_id'      => $company->city_id,
            'cod_state'     => $company->cod_state,
            'zip_code'  => $company->zip_code,
            'address'   => $company->address,
            'status'    => Status::ACTIVE,
        ]);

        SiteAdmin::create([
            'branch_id' => $branch->id,
            'config' => [
                "eat_at_table" => true,
                "local_pickup" => true,
                "reserve_table" => true,
                "pay_reservation" => false,
                "online_payment" => false,
                "change_language" => true,
                "reserve_deposit" => false,
                "deposit_amount" => null,
                "default_language" => $language->id,
                "default_branch" => $branch->id,
                "visibility_in_mobile_app" => false,
                'timezone' => 'Europe/Madrid',
            ],

        ]);

        $week = [
            [
                'day_of_week' => "monday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "tuesday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "wednesday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "thursday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "friday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "saturday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
            [
                'day_of_week' => "sunday",
                "is_active" => false,
                "hours" => json_encode([]),
                "branch_id" => $branch->id,
            ],
        ];
        foreach ($week as $item) {
            OpeningHour::create($item);
        }


        // Corremos el seeder
        Artisan::call('db:seed', [
            '--class' => 'InstallTenantSeeder',
            '--force' => true,
        ]);

        // Si es de prueba, corremos el seeder con los datos de prueba
        if($this->dataTest){
            Log::info("Agregando data de prueba...");
            // Artisan::call('db:seed InstallTenantTestSeeder');
        }

        $root = TenantUser::create([
            'id' => UserAdminTenant::ID,
            'name' => UserAdminTenant::NAME,
            'email' => UserAdminTenant::EMAIL,
            'phone' => UserAdminTenant::PHONE,
            'username' => UserAdminTenant::USERNAME,
            'email_verified_at' => now(),
            'password' => bcrypt(UserAdminTenant::PASSWORD),
            'status' => 'ACTIVE',
            'country_code' => UserAdminTenant::COUNTRY_CODE,
        ]);
        $root->assignRole(Role::ADMIN);

        // Registramos el usuario
        $admin = TenantUser::create([
            'name' => $this->user['contact'],
            'email' => $this->user['emailAdmin'],
            'phone' => $this->user['phone'],
            'username' => 'admin',
            'email_verified_at' => now(),
            'password' => bcrypt($this->user["password"]),
            'status' => 'ACTIVE',
            'country_code' => $this->user["country_code"],
        ]);

        SettingController::set('user.'.$root->id, 'branch_id', $branch->id);
        SettingController::set('user.'.$admin->id, 'branch_id', $branch->id);

        //        Address::create([
        //            'label' => 'Home',
        //            'address' => $this->address["address"],
        //            'apartment' => "",
        //            'latitude' => '',
        //            'longitude' => '',
        //            'user_id' => $admin->id,
        //            'population' => 'population',
        //            'postal_code' => 'postal_code',
        //            'province' => 'province'
        //        ]);

        // Le asignamos el rol de Admin
//        $admin->assignRole(Role::ADMIN);
    }
}
