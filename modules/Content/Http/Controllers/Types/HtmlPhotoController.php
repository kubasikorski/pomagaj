<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;

/**
 * Class HtmlPhotoController
 * @package Modules\Content\Http\Controllers\Types
 */
class HtmlPhotoController extends DefaultController
{
    /**
     * @var array
     */
    public static $params = [
        'position' => 'left',
        'col_xs'   => '6',
        'col_sm'   => '6',
        'col_md'   => '6',
        'col_lg'   => '6',
    ];

    /**
     * @param Content $content
     * @return Content
     */
    public static function edit(Content $content)
    {
        $content->form_data = [
            'range' => [
                '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'
            ]
        ];

        return $content;
    }
}