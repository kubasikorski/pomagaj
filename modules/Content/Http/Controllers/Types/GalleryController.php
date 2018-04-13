<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;
use Modules\Content\Entities\NewsGroups;
/**
 * Class GalleryController
 * @package Modules\Content\Http\Controllers\Types
 */
class GalleryController extends DefaultController
{
    /**
     * @var array
     */
    public static $params = [
        'col_xs'   => '6',
        'col_sm'   => '6',
        'col_md'   => '6',
        'col_lg'   => '6',
        'group_id'   => null
    ];

    /**
     * @param Content $content
     * @return Content
     */
    public static function edit(Content $content)
    {
        $content->form_data = [
            'range' => [
                '12', '6', '4', '3', '2',
            ],
            'groups' => NewsGroups::get()
        ];


        return $content;
    }

    /**
     * @param Content $content
     * @return Content
     */
    public static function update(Content $content)
    {
        $content->files()->detach();

        $files = request()->get('file_item', []);

        if (isset($files['id'])) {
            foreach ($files['id'] as $k => $id) {
                $content->files()->attach($id, [
                    'position' => $k,
                    'title'    => isset($files['title'][$k]) ? $files['title'][$k] : null,
                ]);
            }
        }

        return $content;
    }
}