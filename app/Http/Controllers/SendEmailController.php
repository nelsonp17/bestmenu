<?php

namespace App\Http\Controllers;

use App\Enums\EmailData;
use App\Http\Controllers\Central\TemplateEmailActionsController;
use App\Jobs\ProcessQueuedEmailJob;
use App\Services\EmailMicroservice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

/**
 * Controlador para gestionar el envío de correos electrónicos, tanto simples como basados en plantillas.
 */
class SendEmailController extends Controller
{
    /**
     * Servicio para interactuar con el microservicio de correos.
     * @var EmailMicroservice
     */
    private EmailMicroservice $emailService;

    /**
     * Controlador para gestionar las acciones de las plantillas de correo.
     * @var TemplateEmailActionsController
     */
    private TemplateEmailActionsController $templateEmailActionsController;

    /**
     * Almacena la plantilla de correo cargada actualmente.
     * @var mixed
     */
    public $template;

    /**
     * Nombre del método o plantilla de correo que se está procesando.
     * @var string
     */
    public string $methodName = ''; // Inicializar para evitar problemas si se accede antes de setear

    /**
     * Objeto que contiene datos de configuración para los correos (ej. email de soporte, nombre de la compañía).
     * @var EmailData
     */
    public EmailData $emailData;

    /**
     * Constructor de SendEmailController.
     *
     * @param EmailMicroservice|null $emailService Instancia del servicio de correo (opcional para DI).
     */
    public function __construct(EmailMicroservice $emailService = null) // Permitir null para DI o instanciación por defecto
    {
        parent::__construct();
        $this->emailService = $emailService ?? new EmailMicroservice();
        $this->templateEmailActionsController = new TemplateEmailActionsController(); // Considerar inyectar si es posible
        $this->emailData = new EmailData();
        $this->template = null;
    }

    /**
     * Envía un correo electrónico simple sin usar plantillas.
     *
     * @param Request $request La solicitud HTTP con 'destinatario', 'asunto' y 'mensaje'.
     * @return JsonResponse Respuesta JSON indicando el resultado del envío.
     */
    public function simpleEmail(Request $request): JsonResponse
    {
        $destinatario = $request->input('destinatario', 'nelsonportillo982@gmail.com');
        $asunto = $request->input('asunto', 'Correo de Prueba desde Laravel');
        $mensaje = $request->input('mensaje', 'Este es un correo de prueba enviado desde un evento de Laravel.');

        $data = $this->emailService->sendEmailSimple($destinatario, $asunto, $mensaje);

        // Considerar devolver la respuesta del servicio o un mensaje más informativo
        return response()->json(['mensaje' => 'Solicitud de correo simple procesada.', 'service_response' => $data]);
    }

    public string $subject = 'Correo desde Plantilla';
    public string $env = 'development';
    public string $to = 'testemail@gmail.com';

    /**
     * Maneja el envío real de un correo electrónico basado en una plantilla.
     * Este método es llamado internamente por `processAndSendEmail`.
     *
     * @param Request $request La solicitud HTTP, que puede haber sido modificada para incluir 'to', 'subject', 'env', 'vars'.
     * @param string $methodName El nombre del método/plantilla que se está utilizando.
     * @return JsonResponse Respuesta JSON indicando el resultado del envío.
     */
    private function handleTemplateEmailSend(Request $request, string $methodName): JsonResponse
    {
        try {
            if (!$this->template) {
                $this->getTemplate($methodName); // Asegura que $this->template esté cargado
            }

            if ($this->template && isset($this->template->templateEmail->template_id)) {
                $to = $request->input('to', $this->to);
                $subject = $request->input('subject', $this->subject); // Asunto por defecto más genérico
                $env = $request->input('env', $this->env);
                $vars = $request->input('vars', ""); // Debería ser un JSON string

                $data = $this->emailService->templateSendEmail(
                    $this->template->templateEmail->template_id,
                    $to,
                    $subject,
                    $env,
                    $vars // $vars ya debería ser un string JSON aquí
                );

                return response()->json(['mensaje' => 'Correo con plantilla procesado.', 'template_name' => $methodName, 'service_response' => $data]);
            }
            Log::warning("Intento de enviar correo sin plantilla válida para {$methodName}. Template object: ", ['template' => $this->template]);
            return response()->json(['error' => 'Plantilla no encontrada o inválida para: ' . $methodName], 404);
        } catch (\Exception $e) {
            Log::error("Error al enviar correo para {$methodName}: " . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => 'Error interno al procesar el envío del correo.', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Método central refactorizado para procesar y enviar correos basados en plantillas.
     * Carga la plantilla, prepara las variables (usando un proveedor de datos opcional) y luego llama a `handleTemplateEmailSend`.
     *
     * @param Request $request La solicitud HTTP.
     * @param string $methodName El nombre del método/plantilla.
     * @param callable|null $varsAndMergeDataProvider Una función opcional que recibe ($defaultVars, $request, $emailData, $controllerInstance)
     *                                                y devuelve un array de datos para fusionar en la request (ej. ['vars' => json_encode(...), 'env' => ...]).
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    private function processAndSendEmail(Request $request, string $methodName, callable $varsAndMergeDataProvider = null): JsonResponse
    {
        $this->getTemplate($methodName); // Asegura que $this->template y $this->methodName estén seteados

        if ($request->input('vars') === null && $this->template) {
            $defaultTemplateVars = [];
            $varsFromService = $this->getVarsTemplate(); // Usa $this->template

            if (isset($varsFromService['data']) && is_string($varsFromService['data'])) {
                $decoded = json_decode($varsFromService['data'], true);
                if (is_array($decoded)) {
                    $defaultTemplateVars = $decoded;
                }
            }

            $dataToMerge = [];
            if ($varsAndMergeDataProvider !== null) {
                $dataToMerge = $varsAndMergeDataProvider($defaultTemplateVars, $request, $this->emailData, $this);
            } else {
                // Comportamiento por defecto si no hay callback: usar las vars por defecto de la plantilla.
                $dataToMerge['vars'] = json_encode($defaultTemplateVars);
            }
            $request->merge($dataToMerge);
        }
        // Si 'vars' ya estaba en la request, o no hay plantilla, se usa tal cual.
        // handleTemplateEmailSend usará lo que esté en la request o sus propios valores por defecto.
        Log::info($request);
        return $this->handleTemplateEmailSend($request, $methodName);
    }

    /**
     * Envía un correo de prueba para la recuperación de contraseña.
     *
     * @param Request $request La solicitud HTTP.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function testRecoveryPassword(Request $request): JsonResponse
    {
        return $this->processAndSendEmail($request, 'testRecoveryPassword');
    }

    /**
     * Obtiene las variables por defecto de la plantilla de correo cargada actualmente.
     *
     * @return array|null Un array con las variables de la plantilla (ej. ['data' => 'JSON_STRING']) o null si falla.
     */
    public function getVarsTemplate(): ?array
    {
        if (!$this->template || !isset($this->template->templateEmail->template_id)) {
            Log::warning('getVarsTemplate llamado sin una plantilla válida cargada.', ['current_template' => $this->template]);
            return null;
        }
        return $this->emailService->templateGetVars(['id' => $this->template->templateEmail->template_id]);
    }

    /**
     * Carga una plantilla de correo electrónico basada en el nombre del método.
     * Establece las propiedades `$this->methodName` y `$this->template`.
     *
     * @param string $methodName El nombre del método/plantilla a cargar.
     * @return mixed La plantilla cargada o null si no se encuentra.
     */
    public function getTemplate($methodName)
    {
        $this->methodName = $methodName;
        $this->template = $this->templateEmailActionsController->getTemplate(SendEmailController::class, $this->methodName);
        // Considerar verificar si $this->template es null y loguear o manejarlo.
        if (!$this->template) {
            Log::warning("No se pudo obtener la plantilla para el método: {$methodName}");
        }
        return $this->template;
    }

    /**
     * Fusiona nuevas variables con un conjunto existente de variables.
     *
     * @param array $vars Array de variables base.
     * @param array $newVars Array de nuevas variables a fusionar.
     * @return array El array resultante de la fusión.
     */
    public function setVars(array $vars, array $newVars): array
    {
        return $this->templateEmailActionsController->setVars($vars, $newVars);
    }

    protected array|null $templateVarDataSource;
    /**
     * Prepara la configuración para un envío de correo, incluyendo las variables.
     * No envía el correo, solo devuelve la configuración.
     *
     * @param string $methodName Nombre del método/plantilla.
     * @param array|null $overrideVars Variables para sobrescribir las predeterminadas de la plantilla.
     * @param array $config Configuración adicional para fusionar en el resultado.
     * @return array Array con 'vars' (JSON string) y cualquier otra configuración.
     */
    public function settings(string $methodName=null, ?array $overrideVars = null, array $config = []): array
    {
        if(!empty($methodName)){
            $this->getTemplate($methodName);
        }
        $defaultVarsArray = [];

        if ($this->template) { // Solo intentar obtener vars si la plantilla existe
            if(empty($this->templateVarDataSource)){
                $this->templateVarDataSource = $this->getVarsTemplate();
            }
            $templateVarDataSource = $this->templateVarDataSource;
            if (isset($templateVarDataSource['data']) && is_string($templateVarDataSource['data'])) {
                $decoded = json_decode($templateVarDataSource['data'], true);
                if (is_array($decoded)) {
                    $defaultVarsArray = $decoded;
                }
            }
        }

        $finalVarsArray = $defaultVarsArray;

        if ($overrideVars !== null) {
            $finalVarsArray = $this->setVars($defaultVarsArray, $overrideVars);
        }

        return [
            "vars" => json_encode($finalVarsArray),
            ...$config
        ];
    }

    /**
     * Envía un correo electrónico utilizando la plantilla y variables previamente configuradas (ej. mediante `settings`).
     * Requiere que `$this->methodName` haya sido establecido.
     *
     * @param Request $request La solicitud HTTP.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function sendEmail(Request $request): JsonResponse
    {
        // Asume que $this->methodName fue seteado previamente (ej. por settings)
        // Si $this->methodName no está seteado, esto podría fallar o usar un valor vacío.
        // Sería más robusto si sendEmail siempre recibiera el methodName.
        if (empty($this->methodName)) {
             return response()->json(['error' => 'Method name for template not set.'], 400);
        }
        return $this->processAndSendEmail($request, $this->methodName);
    }

    /**
     * Envía una plantilla de correo a una lista de direcciones de correo electrónico.
     *
     * @param Request $request La solicitud HTTP, puede contener 'subject', 'env', 'vars'.
     * @param array $emails Array de direcciones de correo electrónico destinatarias.
     * @param string $methodName Nombre del método/plantilla a utilizar.
     * @return JsonResponse Respuesta JSON indicando el resultado.
     */
    public function sendTemplateToGivenEmails(Request $request, array $emails, string $methodName): JsonResponse
    {
        try {
            if (!$this->template) {
                $this->getTemplate($methodName);
            }
            if ($this->template && isset($this->template->templateEmail->template_id)) {
                $subject = $request->input('subject', 'Correo Informativo'); // Asunto por defecto
                $env = $request->input('env', 'development');
                $vars = $request->input('vars', ""); // Espera un string JSON

                // Considerar validación de $vars como JSON string
                // y si los emails son válidos.

                foreach ($emails as $to) {
                    // Podrías querer recolectar respuestas o manejar errores individuales
                    $this->emailService->templateSendEmail($this->template->templateEmail->template_id, $to, $subject, $env, $vars);
                }

                return response()->json(['mensaje' => 'Correos programados para envío.', 'template_name' => $methodName]);
            }
            return response()->json(['error' => 'Plantilla no encontrada para: ' . $methodName], 404);
        } catch (\Exception $e) {
            Log::error("Error en sendTemplateToGivenEmails para {$methodName}: " . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => 'Error interno al procesar el envío masivo.', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Envía un correo con las credenciales de acceso.
     *
     * @param Request $request La solicitud HTTP con datos como 'email', 'name', 'domain', 'password', etc.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function credentials(Request $request): JsonResponse
    {
        return $this->processAndSendEmail(
            $request,
            'credentials',
            function (array $defaultVars, Request $req, EmailData $emailData, SendEmailController $controller) {
                $email = $req->input("email");
                $name = $req->input("name");
                $domain = $req->input("domain");
                $password = $req->input("password", UtilsController::generateTemporaryPassword()); // Asegúrate que UtilsController está disponible
                $email_support = $req->input("email_support", $emailData->emailSupport);
                $company = $req->input("company", $emailData->company);

                $varsToSet = $controller->setVars($defaultVars, [
                    "name" => $name, "email" => $email, "password" => $password,
                    "subdomain" => $domain, "email_support" => $email_support, "company" => $company,
                ]);

                return [
                    'to' => $email,
                    'subject' => "¡Bienvenido a tu Panel de Control {$company}! Acceso y Primeros Pasos.",
                    'env' => $emailData->env,
                    'vars' => json_encode($varsToSet),
                ];
            }
        );
    }

    /**
     * Envía un correo notificando un cambio de subdominio.
     *
     * @param Request|array $request La solicitud HTTP o un array de datos.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function changeSubdomain(Request|array $request): JsonResponse
    {
        // Si este método requiere variables específicas que no vienen en el request,
        // necesitaría un callback similar a 'credentials'.
        // Si solo usa 'vars' del request o los defaults de la plantilla, el 'null' está bien.
        return $this->processAndSendEmail($request, 'changeSubdomain');
    }

    /**
     * Envía un correo para la verificación de email del superadministrador.
     *
     * @param Request|array $request La solicitud HTTP o un array de datos, con 'email', 'username', 'code', 'token', etc.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function checkEmailSuperadmin(Request|array $request): JsonResponse
    {
        return $this->processAndSendEmail(
            $request,
            'checkEmailSuperadmin',
            function (array $defaultVars, Request $req, EmailData $emailData, SendEmailController $controller) {
                $expiresAt = $req->input("expiresAt", 60 * 60 * 24);
                $code = $req->input("code", UtilsController::generateOtp());
                $key = $req->input("key", "very_account:email:" . $code); // El punto extra puede ser intencional o un typo.
                $token = $req->input("token", UtilsController::generateEmailVerificationToken());
                $email = $req->input("email");
                $username = $req->input("username");

                Redis::setex($key, $expiresAt, json_encode(['token' => $token, 'email' => $email]));
                $varsToSet = $controller->setVars($defaultVars, [
                    "email" => $email, "username" => $username,
                    "link" => url("/check-email-superadmin?token=" . $token . "&code=" . $code),
                    "company" => $emailData->company,
                ]);
                return [
                    'to' => $email, // Asumiendo que el email es el destinatario
                    'vars' => json_encode($varsToSet),
                    "env" => 'production', // Forzado a production
                ];
            }
        );
    }

    /**
     * Envía un correo con un código OTP (One-Time Password).
     *
     * @param Request|array $request La solicitud HTTP o un array de datos, con 'email', 'code', 'time', 'action', etc.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function optEmail(Request|array $request): JsonResponse
    {
        return $this->processAndSendEmail(
            $request,
            'optEmail',
            function (array $defaultVars, Request $req, EmailData $emailData, SendEmailController $controller) {
                $expiresAt = $req->input("expiresAt", 60 * 15);
                $code = $req->input("code", UtilsController::generateOtp());
                $key = $req->input("key", "otp:email:" . $code);
                $time = $req->input("time", "15 minutos");
                $action = $req->input("action", "Recuperar contraseña");
                $email = $req->input("email");

                Redis::setex($key, $expiresAt, json_encode(['code' => $code, 'email' => $email]));
                $varsToSet = $controller->setVars($defaultVars, [
                    "code" => $code, "time" => $time, "action" => $action,
                ]);
                return [
                    'to' => $email, // Asumiendo que el email es el destinatario
                    'vars' => json_encode($varsToSet),
                    "env" => 'development', // Forzado a development
                ];
            }
        );
    }

    /**
     * Manejador genérico para correos que principalmente usan contenido de plantilla por defecto.
     *
     * @param Request|array $rawRequest La solicitud HTTP o un array de datos.
     * @param string $methodName Nombre del método/plantilla.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    private function handleGenericContentEmail(Request|array $rawRequest, string $methodName): JsonResponse
    {
        $request = ($rawRequest instanceof Request) ? $rawRequest : new Request($rawRequest);

        return $this->processAndSendEmail(
            $request,
            $methodName,
            function (array $defaultVars, Request $req, EmailData $emailData, SendEmailController $controller) {
                // Para estos correos, parece que solo se usa $defaultVars y se configura 'env'.
                // Si hay más lógica específica, se añadiría aquí.
                return [
                    'vars' => json_encode($defaultVars), // Usa las vars por defecto de la plantilla
                    'env' => $emailData->env == "production" ? "production" : "development",
                ];
            }
        );
    }

    /**
     * Propiedad para almacenar los correos encolados.
     * Almacena las configuraciones de correo que se enviarán en lote a través de la cola.
     * Cada elemento es un array con 'methodName' y 'requestData'.
     * @var array
     */
    protected array $emailsQueue = [];

    /**
     * Envía un correo genérico basado en `$this->methodName` previamente establecido.
     * Usado para correos como cambio de términos y condiciones o políticas de privacidad.
     *
     * @param Request|array $request La solicitud HTTP o un array de datos.
     * @return JsonResponse Respuesta JSON del proceso de envío.
     */
    public function send(Request|array $request): JsonResponse
    {
        if (empty($this->methodName)) {
            Log::error(SendEmailController::class->getName() . "::send(). llamado sin que methodName esté establecido.");
            return response()->json(['error' => 'Method name for template not set and is required for send().'], 400);
        }
        return $this->handleGenericContentEmail($request, $this->methodName);
    }


    /**
     * Envía todos los correos encolados.
     * @return void
     */
    public function sendEmails(): void
    {
        foreach ($this->emailsQueue as $emailJobData) {
            try {
                ProcessQueuedEmailJob::dispatch($emailJobData['methodName'], $emailJobData['requestData'])
                    ->delay(now()->addSeconds(10));
                Log::info("Job despachado para email: " . $emailJobData['methodName']);
            } catch (\Exception $e) {
                Log::error("Error al despachar ProcessQueuedEmailJob para {$emailJobData['methodName']}: " . $e->getMessage(), $emailJobData);
                // Considerar cómo manejar errores de despacho aquí (ej. notificar, reintentar manualmente)
            }
        }
        $this->emailsQueue = []; // Limpiar la cola interna del controlador después de despachar los jobs
    }

    /**
     * Agregar un correo a la cola para enviar
     * @param Request|array $request
     * @return void
     */
    public function append(Request|array $request):void
    {
        if (empty($this->methodName)) {
            // Usar self::class para obtener el nombre de la clase actual de forma segura.
            // También puedes usar SendEmailController::class->getName() como tenías.
            Log::error(self::class . "::append() llamado sin que methodName esté establecido.");
            return;
        }

        // Convertir Request a array si es necesario, para serialización en el Job.
        $requestData = ($request instanceof Request) ? $request->all() : $request;

        $this->emailsQueue[] = [
            'methodName' => $this->methodName,
            'requestData' => $requestData
        ];
    }
}
