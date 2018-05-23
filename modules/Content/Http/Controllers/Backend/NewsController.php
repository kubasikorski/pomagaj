<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\NewsGroups;
use Modules\Content\Entities\NewsList;
use Modules\Content\Http\Controllers\Backend\FacebookController;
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
        $filter = session('content.news.filter', []);
        if (count($filter) > 0) {
            $list = $this->getList($filter);
        } else {
            $list = $this->getList(null);
        }
        return view('content::backend.news.index', [
            'list' => $list,
            'groups' => NewsGroups::get(),
            'filter' => $filter,
        ]);
    }

    private function getList($filter = [])
    {
        $list = NewsList::orderBy('date', 'DESC')->where(function ($query) use ($filter) {
            if (isset($filter['group_id'])) {
                $query->where('group_id', $filter['group_id']);
            }
            if (isset($filter['search_text'])) {
                $query->where(function ($query) use ($filter) {
                    $query->where('title', 'LIKE', '%' . $filter['search_text'] . '%');
                    $query->orWhere('short_content', 'LIKE', '%' . $filter['search_text'] . '%');
                    $query->orWhere('content', 'LIKE', '%' . $filter['search_text'] . '%');
                });
            }
            if (isset($filter['date_from']) && $filter['date_from'] != '') {
                $query->whereDate('date', '>=', $filter['date_from']);
            }
            if (isset($filter['date_to']) && $filter['date_to'] != '') {
                $query->whereDate('date', '<=', $filter['date_to']);
            }
        })->paginate(10);
        return $list;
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
            'groups' => NewsGroups::get()
        ]);
    }

    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $FacebookController = new FacebookController();
        $this->grant('content-content-update');
        $model = NewsList::findOrFail($id);
        return view('content::backend.news.edit', [
            'model' => $model,
            'groups' => NewsGroups::get(),
            //'loginUrl'=>$FacebookController->getLoginUrl()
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
            'group_id' => 'required'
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
            'group_id' => 'required'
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
    public function destroy($id)
    {
        $this->grant('content-content-delete');
        NewsList::findOrFail($id)->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.content.news.index'));
    }


    public function filterSet(Request $request)
    {
        $filter = [];
        foreach ($request->get('filter', []) as $k => $v) {
            if ($v) {
                $filter[$k] = $v;
            }
        }
        session()->put('content.news.filter', $filter);
        return redirect(route('backend.content.news.index'));
    }

    public function filterReset()
    {
        session()->forget('content.news.filter');
        return redirect(route('backend.content.news.index'));
    }

}
