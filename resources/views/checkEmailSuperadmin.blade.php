<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- REQUIRED META TAGS -->
    <meta charset="utf-8">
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
    {{--    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> {{-- O la ruta a tu CSS compilado --}}

    @vite('resources/css/app.css')

    <!-- PAGE TITLE -->
    <title>
        @if (isset($checkEmail) && $checkEmail)
            Correo Confirmado
        @else
            Error de Confirmación
        @endif
    </title>

    <!-- FAV ICON (opcional, puedes usar los que ya tienes) -->
    <link rel="icon" type="image" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ asset('/images/theme/theme-favicon-logo.png') }}">
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="bg-white shadow-xl rounded-lg p-8 md:p-12 w-full max-w-md text-center">

            @if (isset($checkEmail) && $checkEmail)
                {{-- Estado de Éxito: Correo ya confirmado o confirmado exitosamente --}}
                <div class="mb-6">
                    <svg class="w-16 h-16 mx-auto text-green-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                    ¡Correo Confirmado!
                </h1>
                <p class="text-gray-600 mb-8">
                    Tu dirección de correo electrónico ha sido confirmada exitosamente.
                    @if (isset($message) && $message)
                        <br> {{ $message }}
                    @endif
                </p>
                <a href="{{ url('/') }}" {{-- Cambia esto a tu ruta de login o dashboard --}}
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                    Ir al Inicio
                </a>
            @else
                {{-- Estado de Error: Token inválido, vencido, etc. --}}
                <div class="mb-6">
                    <svg class="w-16 h-16 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                    Error de Confirmación
                </h1>
                <p class="text-gray-600 mb-8">
                    @if (isset($message) && $message)
                        {{ $message }}
                    @else
                        El enlace de confirmación no es válido, ha expirado o ya ha sido utilizado.
                        Por favor, intenta solicitar un nuevo enlace de confirmación o contacta con soporte si el
                        problema persiste.
                    @endif
                </p>
                <a href="{{ url('/') }}" {{-- Cambia esto a tu ruta de inicio o donde el usuario pueda reintentar --}}
                    class="w-full bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50">
                    Volver al Inicio
                </a>
            @endif

        </div>

        <footer class="mt-12 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'Tu Aplicación') }}. Todos los derechos reservados.
        </footer>
    </div>
</body>

</html>
