<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;
use Modules\Content\Entities\Tree;
use Modules\FileManager\Entities\File;
use Modules\Content\Entities\NewsGroups;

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
            'categories' => $categories,
            'groups' => NewsGroups::get()
        ];
        return $content;
    }

    private static function processTree($tree, Content $content)
    {
        foreach ($tree as $item) {
            if (isset($content->params['title'])) {
                $item->list_title = (isset($content->params['title'][$item->id]) ? $content->params['title'][$item->id] : $item->title);
            } else {
                $item->list_title = null;
            }
            $item->file = (isset($content->params['file'][$item->id]) ? File::where('id', $content->params['file'][$item->id])->first() : null);
            if (isset($content->params['group_id'])) {
                $item->group_id = (isset($content->params['group_id'][$item->id]) ? $content->params['group_id'][$item->id] : null);
            } else {
                $item->group_id = null;
            }
        }
        return $tree;
    }

    public static function update(Content $content)
    {
        $list = [];
        $list['title'] = request()->get('list_title');
        $list['file'] = request()->get('list_file_id');
        $list['group_id'] = request()->get('group_id');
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