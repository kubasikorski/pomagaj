<?php

namespace Modules\Content\Http\Controllers\Frontend;

use Modules\Content\Entities\NewsList;
use Modules\Content\Entities\Content;

/**
 * Class TreeController
 * @package Modules\Content\Http\Controllers\Frontend
 */
class HomeController
{


    public function getHomeContent()
    {
        return [
            'newsList' => $this->getNews(),
            'galleriesList' => $this->getGalleries()
        ];
    }

    private function getNews()
    {
        return NewsList::orderBy('date', 'DESC')->take(4)->get();
    }

    private function getGalleries(){
        return Content::where('type','gallery')->take(4)->orderBy('created_at', 'DESC')->get();
    }

}

