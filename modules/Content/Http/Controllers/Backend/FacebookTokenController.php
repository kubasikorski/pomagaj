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
        \Storage::put('fbtoken',$request->get('fbtoken'));
        return redirect(route('backend.content.news.fb-token'));
    }
}
