<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- REQUIRED META TAGS -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- TAILWIND CSS (asegúrate de tenerlo configurado en tu proyecto) -->
    {{-- Si usas el CDN para desarrollo rápido (no recomendado para producción): --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Si tienes Tailwind compilado en tu app.css: --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}} {{-- O la ruta a tu CSS compilado --}}

    <!-- PAGE TITLE -->
    <title>Mantenimiento</title>

    <!-- FAV ICON (opcional) -->
     <link rel="icon" type="image" href="{{ asset('/images/theme/theme-favicon-logo.png') }}">
     <link rel="apple-touch-icon" href="{{ asset('/images/theme/theme-favicon-logo.png') }}">
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6 text-center">
        <div class="bg-white shadow-xl rounded-lg p-8 md:p-12 w-full max-w-lg">

            <div class="mb-8">
                {{-- Icono de herramientas o similar para mantenimiento --}}
                <svg class="w-20 h-20 mx-auto text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.472-2.472a3.375 3.375 0 00-4.773-4.773L4.74 13.446A3.375 3.375 0 009.512 18.22l2.472-2.472M6.354 5.824l8.292 8.292m3.03-16.19a2.652 2.652 0 00-3.75 0L7.177 3.033a2.652 2.652 0 000 3.75l3.033 3.033a2.652 2.652 0 003.75 0l3.033-3.033a2.652 2.652 0 000-3.75l-3.033-3.033z" />
                </svg>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Sitio en Mantenimiento
            </h1>

            <p class="text-gray-600 text-lg mb-6">
                Actualmente estamos realizando tareas de mantenimiento programado para mejorar nuestros servicios.
            </p>
            <p class="text-gray-600 text-lg mb-8">
                Volveremos a estar en línea pronto. ¡Gracias por tu paciencia!
            </p>

            {{-- Opcional: Puedes añadir un mensaje más específico si lo pasas desde el controlador --}}
            @if (isset($message) && $message)
                <p class="text-sm text-gray-500 mt-4 bg-gray-50 p-3 rounded-md">{{ $message }}</p>
            @endif

        </div>

        <footer class="mt-12 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'Tu Aplicación') }}. Todos los derechos reservados.
        </footer>
    </div>
</body>
</html>
