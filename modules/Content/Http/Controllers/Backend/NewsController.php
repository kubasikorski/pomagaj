<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\NewsGroups;
use Modules\Content\Entities\NewsList;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class NewsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('content-content-index');
        $list = NewsList::orderBy('date', 'DESC')->get();
        return view('content::backend.news.index', ['list' => $list]);
    }

    /**
     * @param int $tree_id
     * @param string $type
     * @param string $space
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function create()
    {
        $this->grant('content-content-update');
        $model = new NewsList();
        return view('content::backend.news.create', [
            'model' => $model,
            'groups'=>NewsGroups::get()
        ]);
    }

    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $this->grant('content-content-update');
        $model = NewsList::findOrFail($id);
        return view('content::backend.news.edit', [
            'model' => $model,
            'groups'=>NewsGroups::get()
        ]);
    }

    /**
     * @param Request $request
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->grant('content-content-update');
        /** @var Content $model */
        $model = NewsList::findOrFail($id);
        $request->validate([
            'title' => 'required',
            'date' => 'required',
            'group_id'=>'required'
        ]);
        $model->update($request->all());
        alert('Wpis został zaktualizowany', 'success');
        return redirect(route('backend.content.news.edit', [$model->id]));
    }

    public function store(Request $request)
    {
        $this->grant('content-content-update');
        /** @var Content $model */
        $model = new NewsList();
        $request->validate([
            'title' => 'required',
            'date' => 'required',
            'group_id'=>'required'
        ]);
        $model->fill(array_merge($request->all(), [
        ]))->save();
        alert('Wpis został utworzony', 'success');
        return redirect(route('backend.content.news.edit', [$model->id]));
    }


    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($tree_id, $id)
    {
        $this->grant('content-content-delete');
        NewsList::findOrFail($id)->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.content.news.index'));
    }

}
