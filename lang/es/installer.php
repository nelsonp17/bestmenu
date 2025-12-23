<?php


return [
    'title' => "Instalador de Food Scan",
    'next'  => "Siguiente paso",
    'welcome' => [
        'templateTitle' => "Bienvenido",
        'title'         => "Instalador de Food Scan",
        'message'       => "Instalación fácil y asistente de configuración.",
        'next'          => "Chequear requerimientos",
    ],
    'requirement' => [
        'templateTitle' => "Paso 1 | Requerimientos del servidor",
        'title'         => "Requerimientos del servidor",
        'next'          => "Verificar permisos",
        "versión"       => "versión",
        "requerido"      => "requerido"
    ],
    'permission' => [
        'templateTitle'       => "Paso 2 | Permisos",
        'title'               => "Permisos",
        'next'                => "Configuración de licencia",
        'permission_checking' => "Chequeo de permisos"
    ],
    'license' => [
        'templateTitle'       => "Paso 3 | Licencia",
        'title'               => "Configuración de licencia",
        'next'                => "Configuración del sitio",
        'active_process'      => "Proceso activo",
        'label'               => [
            'license_key' => "LLave de la licencia"
        ]
    ],
    'site'     => [
        'templateTitle' => "Paso 4 | Configuración del sitio",
        'title'         => "Configuración del sitio",
        'next'          => "Configuración de la base de datos",
        'label'         => [
            'app_name' => "Nombre de la app",
            'app_url'  => "URL de la app",
        ]
    ],
    'database' => [
        'templateTitle' => "Paso 5 | Configuración de la base de datos",
        'title'         => "Configuración de la base de datos",
        'next'          => "Configuración final",
        'fail_message'  => "No se pudo conectar a la base de datos.",
        'label'         => [
            'database_connection' => "Conexión a la base de datos",
            'database_host'       => "Host de la base de datos",
            'database_port'       => "Puerto de la base de datos",
            'database_name'       => "Nombre de la base de datos",
            'database_username'   => "Username de la base de datos",
            'database_password'   => "Contraseña de la base de datos",
        ]
    ],
    'final'    => [
        'templateTitle'   => "Paso 6 | Configuración final",
        'title'           => "Configuración final",
        'success_message' => "La aplicación ha sido instalada exitosamente.",
        'login_info'      => "Información del login",
        'email'           => "Email",
        'password'        => "Contraseña",
        'email_info'      => "admin@example.com",
        'password_info'   => "123456",
        'next'            => "Finalizar",
    ],
    'installed' => [
        'success_log_message' => "Instalador de Food Scan exitosamente INSTALADO sobre",
        'update_log_message'  => "Instalador de Food Scan exitosamente ACTUALIZADO sobre",
    ],
];
