<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suscripción Expirada</title>

    <!-- FAV ICON -->
    <link rel="icon" type="image" href="{{ $favicon }}">
    <!-- PWA  -->
    <meta name="theme-color" content="#6777ef"/>
    <link rel="apple-touch-icon" href="{{ asset('/images/theme/theme-favicon-logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow-md rounded-lg p-8 text-center">
            <svg class="mx-auto h-16 w-16 text-red-500 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>

            <h1 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">
                ¡Tu Suscripción Ha Expirado!
            </h1>

            <p class="mt-4 text-gray-600 dark:text-gray-300">
                Lamentamos informarte que tu suscripción ha finalizado y ya no puedes acceder a nuestros servicios.
            </p>

            <p class="mt-2 text-gray-600 dark:text-gray-300">
                Para continuar disfrutando de todas las funcionalidades, por favor, renueva tu suscripción.
            </p>

            <div class="mt-8">
                <a href="{{-- {{ route('ruta.a.renovar.suscripcion') }} --}}"
                   class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Renovar Suscripción
                </a>
            </div>

            <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
                Si crees que esto es un error, por favor, contacta con nuestro <a href="{{-- {{ route('ruta.a.soporte') }} --}}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">equipo de soporte</a>.
            </p>
        </div>
    </div>
</body>
</html>
