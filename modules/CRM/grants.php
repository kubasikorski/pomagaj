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
            | Dzieci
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
                    [
                        'name' => 'Eksport danych dzieci',
                        'slug' => 'crm-kids-export',
                    ],
                ],
            ],
            [
                'name' => 'Transakcje',
                'slug' => 'crm-transactions',
                'grants' => [
                    [
                        'name' => 'Lista transakcji',
                        'slug' => 'crm-transactions-list',
                    ],
                    [
                        'name' => 'Import transakcji z pliku',
                        'slug' => 'crm-transactions-import',
                    ],
                ],
            ],
            [
                'name' => 'Raporty',
                'slug' => 'crm-reports',
                'grants' => [
                    [
                        'name' => 'Salda dzieci',
                        'slug' => 'crm-reports-kidsbalance',
                    ],
                    [
                        'name' => 'Orzeczenia o niepełnosprawności',
                        'slug' => 'crm-reports-disability',
                    ],
                    [
                        'name' => 'Historia zmian',
                        'slug' => 'crm-reports-kids-log',
                    ],
                ],
            ],

        ],
    ],
];
