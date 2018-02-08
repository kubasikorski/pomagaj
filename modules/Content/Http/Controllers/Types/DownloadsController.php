<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;

/**
 * Class DownloadsController
 * @package Modules\Content\Http\Controllers\Types
 */
class DownloadsController extends DefaultController
{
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