<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cache path
    |--------------------------------------------------------------------------
    |
    | The following path will be used to store cached images.
    |
    */
    'cache_path' => public_path('imagecache'),

    /*
    |--------------------------------------------------------------------------
    | Storage path
    |--------------------------------------------------------------------------
    |
    | The following path will be searched for the image filename, submited
    | by URI.
    |
    */
    'storage_path' => public_path('uploads'),

    /*
    |--------------------------------------------------------------------------
    | Image quality
    |--------------------------------------------------------------------------
    |
    | Quality of cached image (number between 0-100
    |
    */
    'quality' => 75,

    /*
    |--------------------------------------------------------------------------
    | Manipulation templates
    |--------------------------------------------------------------------------
    |
    | Here you may specify your image templates.
    | The keys of this array will define which templates
    | are available in the URI:
    |
    | image/{template}/{filename}
    |
    */
    'templates' => [
        'content_html_photo' => [
            'width' => 1200,
            'height' => null,
            'method' => 'width',
            'bg' => '#FFFFFF',
        ],
        'content_gallery' => [
            'width' => 1200,
            'height' => 675,
            'method' => 'croptop',
            'bg' => '#FFFFFF',
        ],
        'side_thumb' => [
            'width' => 640,
            'height' => 360,
            'method' => 'croptop',
            'bg' => '#FFFFFF',
        ],
        'home_slider' => [
            'width' => 1600,
            'height' => 900,
            'method' => 'crop',
            'bg' => '#FFFFFF',
        ],
        'kid_template' => [
            'width' => 400,
            'height' => 400,
            'method' => 'crop',
            'bg' => '#FFFFFF',
        ],
        'kid_template_xs' => [
            'width' => 110,
            'height' => 160,
            'method' => 'width',
            'bg' => '#FFFFFF',
        ],
        'optimize' => [
            'width' => null,
            'height' => null,
            'method' => 'optimize',
            'bg' => '#FFFFFF',
        ],
    ],

];
