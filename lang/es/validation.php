<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => "El :attribute debe ser aceptado.",
    'accepted_if' => "El :attribute debe ser acpetado cuando :other es :value.",
    'active_url' => "El :attribute no es una URL válida.",
    'after' => "El :attribute debería ser una fecha posterior a :date.",
    'after_or_equal' => "El :attribute debería ser una fecha posterior o igual a :date.",
    'alpha' => "El :attribute debería sólo contener letras.",
    'alpha_dash' => "El :attribute debería sólo contener letras, números, guiones y guiones bajos.",
    'alpha_num' => "El :attribute debería sólo contener letras y números.",
    'array' => "El :attribute debería ser sólo un array.",
    'before' => "El :attribute deebría ser una fecha posterio a :date.",
    'before_or_equal' => "El :attribute debería ser una fecha posterior o igual a :date.",
    'between' => [
        'array' => "El :attribute debería tener entre :min y :max artículos.",
        'file' => "El :attribute debería tener entre :min y :max kilobytes.",
        'numeric' => "El :attribute debería ser entre :min y :max.",
        'string' => "El :attribute debería ser entre :min y :max caracteres.",
    ],
    'boolean' => "El :attribute campo debería ser verdadero or falso.",
    'confirmed' => "La :attribute confirmación no coincide.",
    'current_password' => "La constraseña es incorrecta.",
    'date' => "El :attribute no es una fecha válida.",
    'date_equals' => "El :attribute debería ser una fecha igual a :date.",
    'date_format' => "El :attribute no coincide el formato :format.",
    'declined' => "El :attribute debería ser rechazado.",
    'declined_if' => "El :attribute debería ser rechazado cuando :other es :value.",
    'different' => "El :attribute y :other debería ser diferente.",
    'digits' => "El :attribute debería ser :digits dígitos.",
    'digits_between' => "El :attribute debería ser entre :min y :max dígitos.",
    'dimensions' => "El :attribute tiene dimensiones de imágen no válidas.",
    'distinct' => "El :attribute cmapo tiene un valor duplicado.",
    'doesnt_end_with' => "El :attribute no puede terminar con uno de los siguientes: :values.",
    'doesnt_start_with' => "El :attribute no puede comenzar con uno de los siguientes: :values.",
    'email' => "El :attribute deber ser un emil váildo.",
    'ends_with' => "El :attribute debe terminar con uno de los siguientes: :values.",
    'enum' => "El seleccionado :attribute es inválido.",
    'exists' => "El seleccionado :attribute es inválido.",
    'file' => "El :attribute debe ser un archivo.",
    'filled' => "El :attribute campo debe tener un valor.",
    'gt' => [
        'array' => "El :attribute debe tener más que :value artículos.",
        'file' => "El :attribute debe ser mayo que :value kilobytes.",
        'numeric' => "El :attribute debe ser mayor que :value.",
        'string' => "El :attribute debe ser mayor que :value caracteres.",
    ],
    'gte' => [
        'array' => "El :attribute debe tener :value artículos o más.",
        'file' => "El :attribute debe ser mayor que o igual a :value kilobytes.",
        'numeric' => "El :attribute debe ser mayor que o igula a :value.",
        'string' => "El :attribute debe ser mayor que o igual a :value caracteres.",
    ],
    'image' => "El :attribute debe ser una imágen.",
    'in' => "El seleccionado :attribute es inválido.",
    'in_array' => "El :attribute campo no existe en :other.",
    'integer' => "El :attribute debe ser un entero.",
    'ip' => "El :attribute debe ser una IP válida.",
    'ipv4' => "El :attribute debe ser una dirección IPv4 válida.",
    'ipv6' => "El :attribute deber ser una dirección IPv6 válida.",
    'json' => "El :attribute debe ser un JSON.",
    'lowercase' => "El :attribute debe ser minúscula.",
    'lt' => [
        'array' => "El :attribute debe tener menos que :value artículos.",
        'file' => "El :attribute debe ser menos que :value kilobytes.",
        'numeric' => "El :attribute debe ser menos que :value.",
        'string' => "El :attribute debe ser menos que :value caracteres.",
    ],
    'lte' => [
        'array' => "El :attribute no debe tener más que :value artículos.",
        'file' => "El :attribute debe ser menos que o igual a :value kilobytes.",
        'numeric' => "El :attribute debe ser menos que o igual a :value.",
        'string' => "El :attribute debe ser menos que o igual a :value caracteres.",
    ],
    'mac_address' => "El :attribute debe ser una dirección MAC válida.",
    'max' => [
        'array' => "El :attribute no debe tener más que :max artículos.",
        'file' => "El :attribute no deber ser mayor que :max kilobytes.",
        'numeric' => "El :attribute no deber ser mayor que :max.",
        'string' => "El :attribute no debe ser mayor que :max caracteres.",
    ],
    'max_digits' => "El :attribute no debe tener más que than :max dígitos.",
    'mimes' => "El :attribute deber ser un tipo de archivo: :values.",
    'mimetypes' => "El :attribute deber ser un tipo de archivo: :values.",
    'min' => [
        'array' => "El :attribute debe tener almenos :min artículos.",
        'file' => "El :attribute debe ser almenos de :min kilobytes.",
        'numeric' => "El :attribute debe ser almenos :min.",
        'string' => "El :attribute debe ser almenos :min caracteres.",
    ],
    'min_digits' => "El :attribute debe ser al menos :min dígitos.",
    'multiple_of' => "El :attribute debe ser multiplo de :value.",
    'not_in' => "El seleccionado :attribute es inválido.",
    'not_regex' => "El :attribute formato es inválido.",
    'numeric' => "El :attribute debe ser un número.",
    'password' => [
        'letters' => "El :attribute al menos deber contener una letra.",
        'mixed' => "El :attribute debe al menos contener una letra mayúscula y una minúscula.",
        'numbers' => "El :attribute debe contener al menos un número.",
        'symbols' => "El :attribute debe al menos contener un símbolo.",
        'uncompromised' => "El :attribute dado ha aparecido en una filtración de datos. Por favor eliga uno diferente :attribute.",
    ],
    'present' => "El :attribute debe estar presente.",
    'prohibited' => "El :attribute es prohibido.",
    'prohibited_if' => "El :attribute es prohibido cuando :other es :value.",
    'prohibited_unless' => "El :attribute es prohibido a menos que :other esté en :values.",
    'prohibits' => "El :attribute prohibe que :other esté presente.",
    'regex' => "El :attribute formato es inválido.",
    'required' => "El :attribute es requerido.",
    'required_array_keys' => "El :attribute debe contener entradas para: :values.",
    'required_if' => "El :attribute es requerido cuando :other está :value.",
    'required_if_accepted' => "El :attribute es requerido cuando :other es aceptado.",
    'required_unless' => "El :attribute es requerido a menos que :other esté en :values.",
    'required_with' => "El :attribute es requerido cuando :values está presente.",
    'required_with_all' => "El :attribute es requerido cuando :values están presente.",
    'required_without' => "El :attribute es requerido cuando :values no está presente.",
    'required_without_all' => "El :attribute es requerido cuando ninguno de los :values están presente.",
    'same' => "El :attribute y :other deben coincidir.",
    'size' => [
        'array' => "El :attribute debe contener :size artículos.",
        'file' => "El :attribute debe ser :size kilobytes.",
        'numeric' => "El :attribute debe ser :size.",
        'string' => "El :attribute debe ser :size caracteres.",
    ],
    'starts_with' => "El :attribute debe empezar con uno de los siguientes: :values.",
    'string' => "El :attribute debe ser un string.",
    'timezone' => "El :attribute debe ser una zona horaria válida.",
    'unique' => "El :attribute ya ha sido tomado.",
    'uploaded' => "El :attribute no se pudo cargar.",
    'uppercase' => "El :attribute debe estar en mayúscula.",
    'url' => "El :attribute debe ser una URL válida.",
    'uuid' => "El :attribute debe ser un UUID válido.",

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => "custom-message",
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
