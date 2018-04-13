<?php

return [
    'name'      => 'Content',

    /**
     *  content types
     */
    'types'     => [
        'html'          => [
            'name'   => 'Treść',
            'render' => false
        ],
        'html_photo'    => [
            'name'   => 'Treść + zdjęcie',
            'render' => false
        ],
        'gallery'       => [
            'name'   => 'Galeria zdjęć',
            'render' => false
        ],
        'downloads'     => [
            'name'   => 'Pliki do pobrania',
            'render' => false
        ],
        'ads_list'     => [
            'name'   => 'Lista reklam',
            'render' => false
        ],
        'subcategories'     => [
            'name'   => 'Lista podstron',
            'render' => true
        ],
        'video'         => [
            'name'   => 'Film video',
            'render' => false
        ],

        'component_contact_form' => [
            'name'   => 'Formularz kontaktowy',
            'render' => false
        ],
        'component_kids' => [
            'name'   => 'Podopieczni',
            'render' => true
        ],
        'news_list' => [
            'name'   => 'Aktualności',
            'render' => true
        ]
    ],

    /**
     * templates
     */
    'templates' => [

        // home
        [
            'name'       => 'Strona główna',
            'slug'       => 'home',
            'is_default' => false,
            'spaces'     => [
                [
                    'name'  => 'Lewa',
                    'slug'  => 'left',
                    'class' => 'col-md-8',
                    'types' => [
                        'ads_list',
                    ]
                ],
                [
                    'name'  => 'Prawa',
                    'slug'  => 'right',
                    'class' => 'col-md-4',
                    'types' => [
                        'ads_list',
                    ]
                ]
            ]
        ],

        // text_1_col
        [
            'name'       => 'Treść (1 spalta)',
            'slug'       => 'text_1_col',
            'is_default' => true,
            'spaces'     => [
                [
                    'name'  => 'Środek',
                    'slug'  => 'center',
                    'class' => 'col-xs-12',
                    'types' => [
                        'html',
                        'html_photo',
                        'gallery',
                        'downloads',
                        'video',
                        'component_contact_form',
                        'news_list',
                        'subcategories',
                        'component_kids'
                    ]
                ]
            ]
        ],

        // text_2_col
        [
            'name'       => 'Treść (2 szpalty)',
            'slug'       => 'text_2_col',
            'is_default' => false,
            'spaces'     => [
                [
                    'name'  => 'Lewa',
                    'slug'  => 'left',
                    'class' => 'col-md-4',
                    'types' => [
                        'html',
                        'subcategories'
                    ]
                ],
                [
                    'name'  => 'Prawa',
                    'slug'  => 'right',
                    'class' => 'col-md-8',
                    'types' => [
                        'html',
                        'html_photo',
                        'gallery',
                        'downloads',
                        'video',
                        'news_list',
                        'subcategories',
                        'component_kids'
                    ]
                ]
            ]
        ],
    ]
];
