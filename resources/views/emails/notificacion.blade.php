@component('mail::message')
    # Notificación

    {{$cuerpoMensaje}}

    {{ config('app.name') }}
@endcomponent
