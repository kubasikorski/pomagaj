<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class FacebookTokenController extends Controller
{
    public function index()
    {
        $this->grant('content-content-update');
        return view('content::backend.news.fb-token.index', [
            'fbtoken' => \Storage::get('fbtoken')
        ]);
    }

    public function store(Request $request)
    {
        \Storage::put('fbtoken', $request->get('fbtoken'));
        return redirect(route('backend.content.news.fb-token'));
    }

    public function create(Request $request)
    {
        $url = 'https://graph.facebook.com/'.$request->get('fb_userid').'/accounts?access_token='.$request->get('fb_accessToken');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        \Storage::put('fbtoken', $obj->data[0]->access_token);
        $url = 'https://graph.facebook.com/v19.0/oauth/access_token?grant_type=fb_exchange_token&client_id='.\Config::get('fb.app_id').'&client_secret='.\Config::get('fb.app_secret').'&fb_exchange_token='.$obj->data[0]->access_token;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        \Storage::put('fbtoken', $obj->access_token);
        return redirect(route('backend.content.news.fb-token'));

    }

}
