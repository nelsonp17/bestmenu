<?php

namespace Database\Seeders\Central;

use App\Models\TemplateEmail;
use App\Models\TemplateEmailAction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log; // Opcional: para registrar si se crea o actualiza

class EmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define los datos de las plantillas y sus acciones asociadas
        $templatesWithActions = [
            [
                'template' => [
                    'slug' => 'cambio_de_subdominio',
                    'template_id' => 12,
                    'name_unique' => 'welcome-001_2025_04_26_221036',
                    'category' => 'Subdominio',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'changeSubdomain',
                ]
            ],
            [
                'template' => [
                    'slug' => 'enviar_credenciales_de_acceso',
                    'template_id' => 18,
                    'name_unique' => 'plantilla-de-prueba-3_2025_04_30_193157',
                    'category' => 'acceso',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'credentials',
                ]
            ],
            [
                'template' => [
                    'slug' => 'check_email_superadmin',
                    'template_id' => 31,
                    'name_unique' => 'check_email_superadmin_2025_05_05_231734',
                    'category' => 'check-email',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'checkEmailSuperadmin',
                ]
            ],
            [
                'template' => [
                    'slug' => 'otp_email',
                    'template_id' => 32,
                    'name_unique' => 'otp_email_2025_05_05_235312',
                    'category' => 'otp',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'optEmail',
                ]
            ],
            [
                'template' => [
                    'slug' => 'change_terms_and_conditions',
                    'template_id' => 36,
                    'name_unique' => 'change_terms_and_conditions_2025_06_13_042610',
                    'category' => '',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'changeTermsAndConditions',
                ]
            ],
            [
                'template' => [
                    'slug' => 'change_privacy_policies',
                    'template_id' => 38,
                    'name_unique' => 'change_privacy_policies_2025_06_14_014932',
                    'category' => '',
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => 'changePrivacyPolicies',
                ]
            ],
            [
                'template' => [
                    'slug' => 'welcome_customers',
                    'template_id' => 39,
                    'name_unique' => 'welcomer_customers_2025_08_13_141830'
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => "welcome_customers"
                ]
            ],
            [
                'template' => [
                    'slug' => 'forgot_password_customers',
                    'template_id' => 40,
                    'name_unique' => 'forgot_password_customers_2025_08_13_165031'
                ],
                'action' => [
                    'class_type' => 'App\Http\Controllers\SendEmailController',
                    'action_type' => null,
                    'class_method' => "forgot_password_customers"
                ]
            ]
        ];

        // Itera sobre las plantillas y acciones definidas
        foreach ($templatesWithActions as $item) {
            $templateData = $item['template'];
            $actionData = $item['action'];

            // 1. Asegura la existencia de la plantilla de email
            $template = TemplateEmail::updateOrCreate(
                ['slug' => $templateData['slug']], // Atributos para buscar la plantilla
                $templateData // Valores para actualizar o crear la plantilla
            );

            // 2. Asegura la existencia de la acción asociada, vinculándola a la plantilla
            if ($template) { // Verifica si la plantilla se creó o encontró correctamente
                TemplateEmailAction::updateOrCreate(
                    [
                        // Atributos para buscar la acción específica para esta plantilla
                        'template_email_id' => $template->id,
                        'class_method' => $actionData['class_method'],
                    ],
                    [
                        // Valores para actualizar o crear la acción
                        'class_type' => $actionData['class_type'],
                        'class_method' => $actionData['class_method'],
                        // 'template_email_id' se establece automáticamente por la condición de búsqueda
                    ]
                );
                Log::info("Seeder: class_method '{$actionData['class_method']}' para plantilla '{$templateData['slug']}' asegurada.");
            } else {
                 Log::warning("Seeder: No se pudo crear o encontrar la plantilla con slug '{$templateData['slug']}'. No se creó la acción asociada.");
            }
        }

        $this->command->info('Plantillas de email y acciones centrales sembradas/actualizadas exitosamente.');
    }
}
