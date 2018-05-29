<?php

namespace Modules\Content\Http\Controllers\Types;

use Illuminate\Http\Request;
use Modules\Content\Entities\NewsGroups;
use Modules\Content\Entities\NewsList;
use Modules\Content\Entities\Content;

/**
 * Class ComponentContactFormController
 * @package Modules\Content\Http\Controllers\Types
 */
class NewsListController extends DefaultController
{
    public static $params = [
        'group' => '',
        'showlimit' => '5',
        'template' => 'full',
    ];

    /**
     * @param Content $content
     * @return Content
     */
    public static function edit(Content $content)
    {
        $content->form_data = [
            'groups' => NewsGroups::get()
        ];

        return $content;
    }

    /**
     * @param Content $content
     * @return mixed
     */
    public static function frontendRender(Content $content, $request)
    {
        $id = self::getId($request->getPathInfo());
        $g = $request->input('g');
        $feed = NewsList::where(function ($query) use ($content, $g, $id) {
            if ($content->params['group'] > 0) {
                $query->where('group_id', $content->params['group']);
            }
            if ($g != '') {
                $query->whereHas('group', function ($query) use ($g) {
                    $query->where('slug', $g);
                });
            }
            if ($id > 0) {
                $query->where('id', $id);
            }
        });

        if ($content->params['showlimit'] > 0) {
            return $feed->take($content->params['showlimit'])->orderBy('date', 'DESC')->get();
        } else {
            return $feed->orderBy('date', 'DESC')->paginate(10);
        }
    }

    private static function getId($path)
    {
        $path = str_replace('/pl/aktualnosci/', '', $path);
        return $path;
    }
}