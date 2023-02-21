<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Rdev\MmsUrl\Models\Url;

/**
 * Class UrlController
 * @package App\Http\Controllers\Frontend
 */
class SearchController extends Controller
{
    public function __construct(Request $request)
    {
        $this->request = $request;
    }


    public function __invoke($lang = 'pl')
    {
        $this->request->session()->put('searchValue', $this->request->get('search'));
        $url = parse_url(back()->getTargetUrl());
        return redirect($url['path']);
    }


}