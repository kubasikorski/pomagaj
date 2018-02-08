<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | such as the size rules. Feel free to tweak each of these messages.
    |
    */
    'accepted'             => 'Pole musi zostać zaakceptowany.',
    'active_url'           => 'Pole jest nieprawidłowym adresem URL.',
    'after'                => 'Pole musi być datą późniejszą od :date.',
    'alpha'                => 'Pole może zawierać jedynie litery.',
    'alpha_dash'           => 'Pole może zawierać jedynie litery, cyfry i myślniki.',
    'alpha_num'            => 'Pole może zawierać jedynie litery i cyfry.',
    'array'                => 'Pole musi być tablicą.',
    'before'               => 'Pole musi być datą wcześniejszą od :date.',
    'between'              => [
        'numeric' => 'Pole musi zawierać się w granicach :min - :max.',
        'file'    => 'Pole musi zawierać się w granicach :min - :max kilobajtów.',
        'string'  => 'Pole musi zawierać się w granicach :min - :max znaków.',
        'array'   => 'Pole musi składać się z :min - :max elementów.',
    ],
    'boolean'              => 'Pole musi mieć wartość prawda albo fałsz',
    'confirmed'            => 'Potwierdzenie pola nie zgadza się.',
    'date'                 => 'Pole nie jest prawidłową datą.',
    'date_format'          => 'Pole nie jest w formacie :format.',
    'different'            => 'Pole oraz :other muszą się różnić.',
    'digits'               => 'Pole musi składać się z :digits cyfr.',
    'digits_between'       => 'Pole musi mieć od :min do :max cyfr.',
    'distinct'             => 'The :attribute field has a duplicate value.',
    'email'                => 'Format pola jest nieprawidłowy.',
    'exists'               => 'Zaznaczone pole jest nieprawidłowy.',
    'filled'               => 'Pole jest wymagane.',
    'image'                => 'Pole musi być obrazkiem.',
    'in'                   => 'Zaznaczone wartości są nieprawidłowe.',
    'in_array'             => 'The :attribute field does not exist in :other.',
    'integer'              => 'Pole musi być liczbą całkowitą.',
    'ip'                   => 'Pole musi być prawidłowym adresem IP.',
    'json'                 => 'The :attribute must be a valid JSON string.',
    'max'                  => [
        'numeric' => 'Pole nie może być większy niż :max.',
        'file'    => 'Pole nie może być większy niż :max kilobajtów.',
        'string'  => 'Pole nie może być dłuższy niż :max znaków.',
        'array'   => 'Pole nie może mieć więcej niż :max elementów.',
    ],
    'mimes'                => 'Pole musi być plikiem typu :values.',
    'min'                  => [
        'numeric' => 'Pole musi być nie mniejszy od :min.',
        'file'    => 'Pole musi mieć przynajmniej :min kilobajtów.',
        'string'  => 'Pole musi mieć przynajmniej :min znaków.',
        'array'   => 'Pole musi mieć przynajmniej :min elementów.',
    ],
    'not_in'               => 'Zaznaczone pole jest nieprawidłowe.',
    'numeric'              => 'Pole musi być liczbą.',
    'present'              => 'The :attribute field must be present.',
    'regex'                => 'Format pola jest nieprawidłowy.',
    'required'             => 'Pole jest wymagane.',
    'required_if'          => 'Pole jest wymagane.',
    'required_unless'      => 'The :attribute field is required unless :other is in :values.',
    'required_with'        => 'Pole jest wymagane.',
    'required_with_all'    => 'Pole jest wymagane.',
    'required_without'     => 'Pole jest wymagane.',
    'required_without_all' => 'Pole jest wymagane.',
    'same'                 => 'Pole i :other muszą się zgadzać.',
    'size'                 => [
        'numeric' => 'Pole musi mieć :size.',
        'file'    => 'Pole musi mieć :size kilobajtów.',
        'string'  => 'Pole musi mieć :size znaków.',
        'array'   => 'Pole musi zawierać :size elementów.',
    ],
    'string'               => 'Pole musi zawierać tekst.',
    'timezone'             => 'Pole musi być prawidłową strefą czasową.',
    'unique'               => 'Taka wartość już występuje.',
    'unique_slug'          => 'Taka wartość już występuje.',
    'url'                  => 'Format pola jest nieprawidłowy.',


    'price'            => 'Błędny format ceny',
    'date_date_format' => 'Błędny format daty.',
    'date_time_format' => 'Błędny format daty',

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
    'custom'               => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */
    'attributes'           => [],
];