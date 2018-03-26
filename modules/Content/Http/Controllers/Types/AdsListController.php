<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;

/**
 * Class DownloadsController
 * @package Modules\Content\Http\Controllers\Types
 */
class AdsListController extends DefaultController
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
                    'link_url'    => isset($files['link_url'][$k]) ? $files['link_url'][$k] : null,
                ]);
            }
        }

        return $content;
    }
}