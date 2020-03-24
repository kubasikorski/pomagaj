<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    [
        'name'   => 'Struktura i treści',
        'slug'   => 'module-content',
        'models' => [
            /*
            |--------------------------------------------------------------------------
            | Tree
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Drzewo kategorii',
                'slug'   => 'module-content-tree',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'content-tree-index',
                    ],
                    [
                        'name'   => 'Drzewo - E-learning',
                        'slug'   => 'content-tree-elearning',
                    ],
                    [
                        'name'   => 'Drzewo - wszystkie gałęzie',
                        'slug'   => 'content-tree-allnodes',
                    ],
                    [
                        'name'   => 'grant-create',
                        'slug'   => 'content-tree-create',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'content-tree-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'content-tree-delete',
                    ]
                ],
            ],
            /*
            |--------------------------------------------------------------------------
            | Content
            |--------------------------------------------------------------------------
            */
            [
                'name'   => 'Treści',
                'slug'   => 'module-content-content',
                'grants' => [
                    [
                        'name'   => 'grant-index',
                        'slug'   => 'content-content-index',
                    ],
                    [
                        'name'   => 'grant-create',
                        'slug'   => 'content-content-create',
                    ],
                    [
                        'name'   => 'grant-update',
                        'slug'   => 'content-content-update',
                    ],
                    [
                        'name'   => 'grant-delete',
                        'slug'   => 'content-content-delete',
                    ],
                    [
                        'name'   => 'grant-position',
                        'slug'   => 'content-content-position',
                    ],
                    [
                        'name'   => 'Aktualności',
                        'slug'   => 'content-content-news',
                    ],
                ],
            ],
        ],
    ],
];
