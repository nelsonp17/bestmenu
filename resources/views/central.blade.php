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

    <!-- Script para forzar recarga de recursos CSS/Fuentes -->
    <script>
    // Versión de la caché para fuentes - incrementar cuando se actualicen las fuentes
    const FONT_CACHE_VERSION = '{{ env('VITE_APP_VERSION', date('YmdHis')) }}';

    // Añadir versión de caché a las URLs de CDN para forzar recarga
    document.addEventListener("DOMContentLoaded", function() {
        const linkTags = document.getElementsByTagName('link');
        for (let i = 0; i < linkTags.length; i++) {
            if (linkTags[i].rel === 'stylesheet' && linkTags[i].href.includes('cdn')) {
                const currentHref = linkTags[i].href;
                linkTags[i].href = currentHref + (currentHref.includes('?') ? '&' : '?') + 'v=' + FONT_CACHE_VERSION;
            }
        }
    });
    </script>

    <!-- Cargamos los iconos Lab desde local ya que no tienen CDN -->
    <link rel="stylesheet" href="{{ asset('themes/default/fonts/lab/lab.css') }}">

    <!-- CUSTOM STYLE -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('themes/default/css/custom.css') }}">
    <!-- PAGE TITLE -->
    <title>{{ $title }}</title>

    <!-- FAV ICON -->
    <link rel="icon" type="image" href="{{ $favicon }}">

    <!-- PWA  -->
    <meta name="theme-color" content="#6777ef" />
    <link rel="apple-touch-icon" href="{{ asset('/images/theme/theme-favicon-logo.png') }}">
{{--    <link rel="manifest" href="{{ asset('/manifest.json') }}">--}}
{{--    <meta name="csrf-token" content="{{ csrf_token() }}">--}}

</head>

<body>

<div id="app">
    <default-component></default-component>
</div>

<script>
    const APP_URL = "{{ env('VITE_HOST') }}";
    const APP_KEY = "{{ env('VITE_API_KEY') }}";
    const GOOGLE_TOKEN = "{{ env('VITE_GOOGLE_MAP_KEY') }}";
</script>

@vite('resources/js/central.ts')

<script src="{{ asset('themes/default/js/jquery-v3.7.1.min.js') }}"></script>
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>--}}
<script src="{{ asset('themes/default/js/drawer.js') }}" defer></script>
<script src="{{ asset('themes/default/js/modal.js') }}" defer></script>
<script src="{{ asset('themes/default/js/jqueryScript.js') }}" defer></script>
<script src="{{ asset('themes/default/js/tabs.js') }}" defer></script>
<script src="{{ asset('themes/default/js/jqueryDropdown.js') }}" defer></script>
{{--<script src="{{ asset('themes/default/js/apexcharts/apexcharts.min.js') }}" defer></script>--}}
</body>

</html>
