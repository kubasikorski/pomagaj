<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    [
        'name'   => 'Administracja',
        'slug'   => 'module-admin',
        'models' => [
            /*
            |--------------------------------------------------------------------------
            | BackendUser
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Użytkownicy',
                'slug'   => 'module-admin-backend-user',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'backend-user-index',
                    ],
                    [
                        'name'   => 'grant-create',
                        'slug'   => 'backend-user-create',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'backend-user-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'backend-user-delete',
                    ],
                ],
            ],
            /*
            |--------------------------------------------------------------------------
            | Translation
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Tłumaczenia',
                'slug'   => 'module-admin-translation',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'backend-translation-index',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'backend-translation-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'backend-translation-delete',
                    ],
                    [
                        'name'   => 'grant-import',
                        'slug'   => 'backend-translation-import',
                    ],
                    [
                        'name'   => 'grant-export',
                        'slug'   => 'backend-translation-export',
                    ],
                ],
            ],
            /*
            |--------------------------------------------------------------------------
            | Domain
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Domeny',
                'slug'   => 'module-admin-domain',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'backend-domain-index',
                    ],
                    [
                        'name'   => 'grant-create',
                        'slug'   => 'backend-domain-create',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'backend-domain-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'backend-domain-delete',
                    ],
                ],
            ],
            /*
            |--------------------------------------------------------------------------
            | Locale
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Języki',
                'slug'   => 'module-admin-locale',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'backend-locale-index',
                    ],
                    [
                        'name'   => 'grant-create',
                        'slug'   => 'backend-locale-create',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'backend-locale-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'backend-locale-delete',
                    ],
                ],
            ],
        ],
    ],
];
