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
    public static function frontendRender(Content $content,$request)
    {
        $feed = NewsList::where(function ($query) use ($content) {
            if ($content->params['group'] > 0) {
                $query->where('group_id', $content->params['group']);
            }
        });
        if ($content->params['showlimit'] > 0) {
            $feed->take($content->params['showlimit']);
            return $feed->orderBy('date', 'DESC')->get();
        }else{
            return $feed->orderBy('date', 'DESC')->paginate(10);
        }

    }
}