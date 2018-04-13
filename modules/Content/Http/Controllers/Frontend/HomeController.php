<?php

namespace Modules\Content\Http\Controllers\Frontend;

use Modules\Content\Entities\NewsList;

/**
 * Class TreeController
 * @package Modules\Content\Http\Controllers\Frontend
 */
class HomeController
{


    public function getHomeContent()
    {
        return [
            'newsList' => $this->getNews()
        ];
    }

    private function getNews()
    {
        return NewsList::orderBy('date', 'DESC')->take(4)->get();
    }

}

