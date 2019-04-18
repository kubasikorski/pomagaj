<?php

namespace Modules\Content\Http\Controllers\Types;

use Modules\Content\Entities\Content;

/**
 * Class VideoController
 * @package Modules\Content\Http\Controllers\Types
 */
class VideoController extends DefaultController
{
    /**
     * @var array
     */
    public static $params = [
        'proportion' => '16by9',
        'video_tag' => '',
    ];

    /**
     * @var string
     */
    public static $youtube_pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';
    public static $fb_pattern = '.*video.*.fbcdn.net.*';

    /**
     * @param Content $content
     * @return Content
     */
    public static function edit(Content $content)
    {
        $content->form_data = [
            'proportion' => [
                '16by9' => '16:9',
                '4by3' => '4:3',
            ]
        ];

        return $content;
    }

    /**
     * @return array
     */
    public static function validate()
    {
        return [
            'content' => [
                'url',
//                'regex:'.self::$youtube_pattern,
            ],
        ];
    }

    /**
     * @param Content $content
     * @return Content
     */
    public static function update(Content $content)
    {
        $params = $content->params;
        $vt = self::getVideoTag(request()->get('content'));
        if ($vt) {
            $params['video_tag'] = self::getVideoTag(request()->get('content'));
        }
        $content->params = $params;

        return $content;
    }

    /**
     * @param string $link
     * @return string
     */
    public static function getVideoTag($link)
    {
        preg_match(self::$youtube_pattern, $link, $matches);
        if ($matches) {
            return $matches[1];
        } else {
            return null;
        }
    }

    public static function frontendRender(Content $content, $request)
    {
        $response = [];
        $url = $content->content;
        preg_match('/.*video.*.fbcdn.net.*/', $url, $fbv);
        if(isset($fbv[0])){
            $response['type']='fb';
            return $response;
        }
        else{
            $response['type']='yt';
            return $response;
        }
        return null;
    }

}