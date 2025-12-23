<?php

namespace App\Services; // Ajusta el namespace según tu estructura

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log; // Para el manejo de logs
use stdClass;

class EmailMicroservice
{
    private $credentials;
    private $baseUrl;
    private $baseUrlApi;
    private $token;
    private $httpClient;
    public $templates; // Para almacenar las plantillas

    public function __construct()
    {
        $this->credentials = [
            'email' => 'juanasharkey13@gmail.com',
            'password' => 'Bestmenu08$.04-24',
        ];
        $this->baseUrl = "https://emails.autoges.eu/";
        $this->baseUrlApi = "https://emails.autoges.eu/api/v1";
        $this->token = "";
        $this->httpClient = new Client([
            'base_uri' => $this->baseUrlApi,
            'timeout'  => 10.0, // Timeout de la petición
        ]);
        $this->templates = new stdClass();
    }

    public function externalLinkEditor(string $slug): string
    {
        return $this->baseUrl . "/session/editor/" . $slug . "?token=" . $this->token;
    }

    public function externalLinkPreview(int $id): string
    {
        return $this->baseUrl . "/preview/template/" . $id;
    }

    public function login(): string
    {
        try {
            $response = $this->httpClient->post($this->baseUrlApi .'/auth/login', [
                'json' => $this->credentials,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            $this->token = $data['data'];
            return $this->token;
        } catch (GuzzleException $e) {
            Log::error('Error al iniciar sesión en el microservicio de emails: ' . $e->getMessage());
            return ""; // Devuelve cadena vacía en caso de error
        }
    }

    public function init(): string
    {
        if (empty($this->token)) {
            $this->login();
        }
        return $this->token;
    }

    // Función para manejar las peticiones a la API con manejo de errores
    private function apiRequest(string $method, string $endpoint, array $options = [])
    {
        try {
            $endpoint = $this->baseUrlApi . $endpoint;
            if (empty($this->token)) {
                $this->init();
            }

            $headers = [
                'Authorization' => "Bearer {$this->token}",
                'Accept' => 'application/json', // Asegura que esperamos JSON
            ];

            // Si ya existen headers, los combina, si no los crea.
            $options['headers'] = isset($options['headers'])
                ? array_merge($headers, $options['headers'])
                : $headers;

            $response = $this->httpClient->request($method, $endpoint, $options);
            $data = json_decode($response->getBody()->getContents(), true);

            return $data;
        } catch (GuzzleException $e) {
            Log::error("Error en la petición a {$endpoint}: " . $e->getMessage());
            $response = $e->getResponse();
            if ($response) {
                $body = $response->getBody()->getContents();
                Log::error("Response Body from {$endpoint}: " . $body);
            }
            return null; // o podrías lanzar una excepción personalizada
        }
    }

    // Grupo token
    public function tokenEncode(array $value, string $secret, int $exp): ?array
    {
        return $this->apiRequest('POST', '/token/encode', [
            'json' => [
                'value' => $value,
                'secret' => $secret,
                'exp' => $exp,
            ],
        ]);
    }

    public function tokenDecode(string $secret, string $token): ?array
    {
        return $this->apiRequest('GET', '/token/decode', [
            'query' => [
                'secret' => $secret,
                'token' => $token,
            ],
        ]);
    }

    public function generateSecret(int $length): ?array
    {
        return $this->apiRequest('GET', "/token/generate_secret?length={$length}");
    }

    // Grupo Send Email
    public function sendEmailSimple(string|array $to, string $subject, string $message): ?array
    {
        return $this->apiRequest('POST', '/send/email', [
            'query' => [
                'to' => $to,
                'subject' => $subject,
                'message' => $message,
            ],
        ]);
    }

    public function sendEmailHTML(string|array $to, string $subject, string $html): ?array
    {
        return $this->apiRequest('POST', '/send/email_html', [
            'query' => [
                'to' => $to,
                'subject' => $subject,
                'html' => $html,
            ],
        ]);
    }

    public function sendEmailTemplate(string|array $to, string $subject, int $template_id, int $userEditorId, ?string $vars = null): ?array
    {
        return $this->apiRequest('POST', '/send/email_html', [
            'query' => [
                'to' => $to,
                'subject' => $subject,
                'template_id' => $template_id,
                'userEditorId' => $userEditorId,
                'vars' => $vars,
            ],
        ]);
    }

    // Grupo Template
    public function templateCreate(string $name, string $slug, bool $share, string $vars, string $content_html, string $content_json, string $imagen_base64, string $state = "activo"): ?array
    {
        return $this->apiRequest('POST', '/templates/create', [
            'query' => [
                'slug' => $slug,
                'state' => $state,
                'vars' => $vars,
                'share' => $share,
                'content_html' => $content_html,
                'content_json' => $content_json,
                'imagen_base64' => $imagen_base64,
                'name' => $name,
            ],
        ]);
    }

    public function templateGlobalList(): ?array
    {
        return $this->apiRequest('POST', '/templates/global_list');
    }

    public function templateUpdate(int $id, string $state = "activo", ?string $vars = null, string $content_html, string $content_json, string $imagen_base64): ?array
    {
        return $this->apiRequest('POST', '/templates/update', [
            'json' => [
                'id' => $id,
                'state' => $state,
                'vars' => $vars,
                'content_html' => $content_html,
                'content_json' => $content_json,
                'imagen_base64' => $imagen_base64,
            ],
        ]);
    }

    public function templateRename(int $id, string $name): ?array
    {
        return $this->apiRequest('POST', '/templates/rename', [
            'json' => [
                'id' => $id,
                'name' => $name,
            ],
        ]);
    }

    public function templateByUser(int $limit, int $offset): ?array
    {
        $data = $this->apiRequest('POST', '/templates/by_user', [
            'json' => [
                'limit' => $limit,
                'offset' => $offset,
            ],
        ]);

        if ($data) {
           $this->templates = (object) $data['data'];
        }
        return $data;
    }

    public function templateById(int $id): ?array
    {
        return $this->apiRequest('POST', '/templates/by_id', [
            'json' => [
                'id' => $id,
            ],
        ]);
    }

    public function templateBySlug(string $slug): ?array
    {
        return $this->apiRequest('POST', '/templates/by_slug', [
            'json' => [
                'slug' => $slug,
            ],
        ]);
    }

    public function templateByNameUnique(string $name_unique): ?array
    {
        return $this->apiRequest('POST', '/templates/by_name_unique', [
            'json' => [
                'name_unique' => $name_unique,
            ],
        ]);
    }

    public function templateDelete($id): ?array
    {
        return $this->apiRequest('POST', '/templates/delete', [
            'json' => [
                'id' => $id,
            ],
        ]);
    }

    public function templateSaveGlobalList(string $list): ?array
    {
        return $this->apiRequest('POST', '/templates/save_global_list', [
            'json' => [
                'list' => $list,
            ],
        ]);
    }

    public function templateSendEmail(int $id, string|array $to, string $subject, string $env, ?string $vars = null): ?array
    {
        return $this->apiRequest('POST', '/templates/send_email', [
            'json' => [
                'id' => $id,
                'emails' => $to,
                'subject' => $subject,
                'env' => $env,
                'vars' => $vars,
            ],
        ]);
    }

    public function templateDuplicate(int $id, string $name, string $slug): ?array
    {
        return $this->apiRequest('POST', '/templates/duplicate', [
            'json' => [
                'id' => $id,
                'name' => $name,
                'slug' => $slug,
            ],
        ]);
    }
    /**
     * @param array $form  ['id' => int, 'slug' => string, 'name_unique' => string]  solo uno de estos parametros es requerido, los demas opcionales
     */
    public function templateGetVars(array $form): ?array
    {
        return $this->apiRequest('POST', '/templates/template_vars', [
            'json' =>  $form
        ]);
    }
}

