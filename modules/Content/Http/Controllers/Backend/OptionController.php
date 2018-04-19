<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\Content;
use Modules\Content\Entities\Option;
use Modules\Content\Entities\Tree;
use Modules\Content\Entities\Type;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers\Backend
 */
class OptionController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('content-option-index');
        return view('content::backend.option.index', [
            'list' => self::getOptions()
        ]);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request)
    {
        $this->grant('content-option-update');
        $this->validate($request, [
            'option.top_banner_image' => 'required|exists:file_manager_files,id',
            'option.top_banner_url' => 'required',
        ]);
        foreach ($request->get('option', []) as $slug => $value) {
            Option::whereSlug($slug)->update(['value' => $value]);
        }
        \Alert::success('Dane zostały zaktualizowane!');
        return redirect(route('backend.content.option.index'));
    }

    /**
     * @return mixed
     */
    public static function getOptions()
    {
        return Option::get(['slug', 'value'])->keyBy('slug');
    }
}