<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    [
        'name' => 'CRM',
        'slug' => 'module-crm',
        'models' => [
            /*
            |--------------------------------------------------------------------------
            | Tree
            |--------------------------------------------------------------------------
            */
            [
                'name' => 'Dzieci',
                'slug' => 'crm-kids',
                'grants' => [
                    [
                        'name' => 'Lista dzieci',
                        'slug' => 'crm-kids-index',
                    ],
                    [
                        'name' => 'Edycja dziecka',
                        'slug' => 'crm-kids-update',
                    ],
                    [
                        'name' => 'Usuwanie dziecka',
                        'slug' => 'crm-kids-delete',
                    ],
                    [
                        'name' => 'Dodawanie dziecka',
                        'slug' => 'crm-kids-create',
                    ],
                ],
            ],

        ],
    ],
];
