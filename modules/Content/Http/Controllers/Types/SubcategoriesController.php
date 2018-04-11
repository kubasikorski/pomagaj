<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;
use Modules\Content\Entities\Tree;
use Modules\FileManager\Entities\File;

/**
 * Class DownloadsController
 * @package Modules\Content\Http\Controllers\Types
 */
class SubcategoriesController extends DefaultController
{
    public static function edit(Content $content)
    {
        $tree = Tree::where('parent_id', $content->tree_id)->defaultOrder()->get();
        $categories = self::processTree($tree, $content);
        $content->form_data = [
            'categories' => $categories
        ];
        return $content;
    }

    private static function processTree($tree, Content $content)
    {
        foreach ($tree as $item) {
            $item->list_title = ($content->params['title'][$item->id] ? $content->params['title'][$item->id] : $item->title);
            $item->file = (isset($content->params['file'][$item->id]) ? File::where('id', $content->params['file'][$item->id])->first() : null);
        }
        return $tree;
    }

    public static function update(Content $content)
    {
        $list = [];
        $list['title'] = request()->get('list_title');
        $list['file'] = request()->get('list_file_id');
        $content->params = $list;
        return $content;
    }

    /**
     * @param Content $content
     * @return mixed
     */
    public static function frontendRender(Content $content, $request)
    {
        $tree = Tree::where('parent_id', $content->tree_id)->defaultOrder()->get();
        return self::processTree($tree, $content);
    }


}