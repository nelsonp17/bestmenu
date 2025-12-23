<?php

namespace App\Http\Controllers\Central;

use App\Enums\UserAdminTenant;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SendEmailController;
use App\Http\Requests\CreateNotificationForTenantRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\UpdateCentralNotificationRequest;
use App\Models\ResponsibleContact;
use App\Models\Tenant;
use App\Models\TenantNotification;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CentralNotificationController extends CrudAbstract
{
    /**
     * Display a listing of the resource.
     */

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }
    public function store(CreateNotificationForTenantRequest $request)
    {
        return $this->parentStore($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->parentShow(TenantNotification::find($id));
    }


    /**
     * @throws HttpExceptionInterface
     */
    public function update(UpdateCentralNotificationRequest $request, Tenant $tenant, $notification_id)
    {
        return $this->exec(function () use ($tenant, $notification_id) {
            $this->row = $this->updateLogic($tenant, $notification_id);
            return $this->resource();
        }, ['request' => $request]);

    }

    /**
     * Remove the specified resource from storage.
     * @throws HttpExceptionInterface
     */
    public function destroy(Tenant $tenant, $notification_id)
    {
        return $this->tryCatch(function () use ($tenant, $notification_id) {
            $tenant->run(function() use($notification_id){
                $notification = TenantNotification::find($notification_id);
                return $notification->delete();

            });

            return response('', 202);
        });

    }
    private function sendEmails(string $tenantId, $terms=true): void
    {
        $controller = null;
        // $users = TenantUser::where("email", "!=", UserAdminTenant::EMAIL)->get();
        $users = ResponsibleContact::where(['tenant_id' => $tenantId])->get();
        Carbon::setLocale('es');
        $row = Carbon::now()->addMonth();
        $controller = new SendEmailController();
        $controller->getTemplate($terms ? 'changeTermsAndConditions' : 'changePrivacyPolicies');
        foreach ($users as $user) {
            if($terms){
                $settings = $controller->settings(null, [
                    "username" => $user->name,
                    "fecha" => $row->isoFormat('DD \d\e MMMM \d\e YYYY'),
                    "link" => $controller->emailData->pages['Términos y condiciones'],
                    "faq" => $controller->emailData->pages['faq'],
                    "email_support" => $controller->emailData->emailSupport,
                    "company" => $controller->emailData->company,
                    "website" => $controller->emailData->baseUrl(),
                ], [
                    'to' => $user->email,
                    'subject'=> "Actualización Importante: Nuevos Términos y Condiciones",
                ]);
            }else{
                $settings = $controller->settings(null, [
                    "username" => $user->name,
                    "fecha" => $row->isoFormat('DD \d\e MMMM \d\e YYYY'),
                    "link" => $controller->emailData->pages['Políticas de Privacidad'],
                    "faq" => $controller->emailData->pages['faq'],
                    "email_support" => $controller->emailData->emailSupport,
                    "company" => $controller->emailData->company,
                    "website" => $controller->emailData->baseUrl(),
                ], [
                    'to' => $user->email,
                    'subject'=> "Actualización Importante: Nuevas Política de Privacidad",
                ]);
            }
            $controller->append($settings);

        }
        $controller->sendEmails();
    }

    public function newLegalInformation(Request $request){
        return $this->tryCatch(callback: function () use ($request) {
            $request->validate([
                'fiscalInfo'=>'required|boolean'
            ]);


            $allTenants = Tenant::pluck('id')->toArray();
            $fiscalInfo = (bool) $request->input('fiscalInfo', true);
            $message = ($fiscalInfo ? 'Actualización Importante: Nuevos Términos y Condiciones':'Actualización Importante: Política de Privacidad');
            foreach ($allTenants as $tenant_id) {
                $tenant = Tenant::find($tenant_id);
                try{
                    $tenant->run(function () use ($fiscalInfo, $request,$message) {
                        $ids = TenantUser::role('Admin')->pluck('id');

                        $notification = TenantNotification::create([
                            'message' => $message,
                            'sent_date' => now(),
                            'fiscalInfo' => $fiscalInfo,
                        ]);


                        foreach ($ids as $id) {
                            $notification->users()->attach($id,[
                                'id' => Str::uuid(),
                                'created_at'=> now()
                            ]);
                        }
                            // return $notification->toArray();
                    });
                    $this->sendEmails($tenant->id, $fiscalInfo==true);
                }catch (\Exception $exception){
                    Log::error($exception->getMessage());
                }
            }

            Redis::publish('notifications', json_encode([
                'message' => $message,
                'job' => "new_notification",
                'data' => null,
                'success' => null,
                'created_at' => now(),
            ]));

            return response()->json(['data'=>'Notificaciones guardadas correctamente']);
        });

    }

    public function updateLogic($tenant=null, $notification_id=null)
    {
        $this->row = $tenant->run(function () use ($notification_id){
            $tenant_notification = TenantNotification::find($notification_id);
            return $tenant_notification->update($this->request->all());
        });
        return $this->row;
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {

            $allNotifications = collect();
            $tenants = Tenant::with(['tenancyCompany.company'])->get();

            foreach ($tenants as $tenant) {

                $notifications = $tenant->run(function () use ( $orderColumn, $orderType,$tenant) {
                    return TenantNotification::whereNull('fiscalInfo')->orderBy($orderColumn ?? 'created_at', $orderType ?? 'desc')->get()->toArray();

                });

                for ($i = 0; $i < count($notifications); $i++) {
                    $notifications[$i]['tenant_id'] = $tenant->id;
                    $notifications[$i]['tenant'] = $tenant->tenancyCompany->company->name;
                }
                // $notifications->each(function ($notification) use ($tenant){

                //     $notification->tenant_id = $tenant->id;
                // });

                $allNotifications = $allNotifications->merge($notifications);

            }

            $this->rows = $allNotifications;

            return $allNotifications;

        });
    }

    public function deleteLogic()
    {
    }

    public function storeLogic()
    {
        $requestData = $this->request->validated();
        $requestData['sent_date'] = now(); // Asignamos la fecha en que se entrega

        $createdNotifications = [];
        DB::transaction(function () use ($requestData, &$createdNotifications) {
            //$uniqueTimestamp = Carbon::now()->toIso8601String();
            $uniqueTimestamp = Str::uuid();
            $file = null;
            // Resultado: "2024-05-17T10:30:55.123456Z"

//            dd($this->request->hasFile('attached_file'));

            if ($this->request->hasFile('attached_file')){
                $this->upload(CentralNotificationController::class, "attached_file", $uniqueTimestamp);
                $file = $this->manager->hasFirstFile(CentralNotificationController::class, $uniqueTimestamp);
            }

            foreach ($requestData['selected_tenants'] as $tenant_id) {
                $tenant = Tenant::find($tenant_id);
                $tenant->run(function () use ($file, $requestData, &$createdNotifications, $tenant_id) {
                    $ids = TenantUser::role('Admin')->pluck('id');

                    $message = [
                        'message' => $this->request->message,
                        'file' => $file,
                    ];
                    $message = json_encode($message);
                    $requestData['message'] = $message;
                    $notification = TenantNotification::create($requestData);

                    foreach ($ids as $id) {
                        $notification->users()->attach($id,[
                            'id' => Str::uuid(),
                            'created_at'=> now()
                        ]);
                    }

                    // Agregar la notificación creada al array
                    $createdNotifications[] = [
                        'id' => $notification->id,
                        'tenant_id' => $tenant_id,
                        'message' => $notification->message,
                        'sent_date' => $notification->sent_date
                    ];
                });
            }
        });

        // Obtener el prefijo de Redis desde la configuración
        Redis::publish('notifications', json_encode([
            'message' => "Nueva notificación enviada",
            'job' => "new_notification",
            'data' => [
                'count' => count($createdNotifications),
                'tenants' => $requestData['selected_tenants']
            ],
            'success' => true,
            'created_at' => now(),
        ]));

        // Return the created entities. $this->resource() will wrap this in 'data'.
        $this->row = (object) ['notifications' => $createdNotifications, 'count' => count($createdNotifications)];
        return $this->row;
    }
}
