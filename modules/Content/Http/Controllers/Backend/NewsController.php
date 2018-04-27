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
        $this->grant('content-content-update');
        $model = NewsList::findOrFail($id);
        return view('content::backend.news.edit', [
            'model' => $model,
            'groups' => NewsGroups::get()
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
    public function destroy($tree_id, $id)
    {
        $this->grant('content-content-delete');
        NewsList::findOrFail($id)->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.content.news.index'));
    }

    public function publishFB($id)
    {
        $fb = new \Facebook\Facebook([
            'app_id' => \Config::get('fb.app_id'),
            'app_secret' => \Config::get('fb.app_secret'),
            'default_graph_version' => 'v2.10',
            'default_access_token' => \Config::get('fb.token'),
        ]);
        $response = $fb->get('/me/accounts');
        $body = json_decode($response->getBody());
        foreach ($body->data as $page) {
            if ($page->id == '179632095392980') {
                $access_token = $page->access_token;
            }
        }
        if (isset($access_token)) {
            //https://developers.facebook.com/tools/explorer/2358877117463216?method=POST&path=1592068731085262%2Ffeed&version=v2.12
            $model = NewsList::findOrFail($id);
            $linkData = [
                'link' => ($model->read_more_url != '' ? $model->read_more_url : 'http://pomagaj.org.pl'),
                'message' => $model->short_content,
                'picture' => ($model->file->file_name != '' ? route('imagecache', ['side_thumb', $model->file->file_name]) : null),
            ];
            try {
                $response = $fb->post('/' . \Config::get('fb.fanpage_id') . '/feed', $linkData, $access_token);
            } catch (\Facebook\Exceptions\FacebookResponseException $e) {
                alert('Graph returned an error: ' . $e->getMessage(), 'danger');
                return redirect(route('backend.content.news.edit', [$model->id]));
            } catch (\Facebook\Exceptions\FacebookSDKException $e) {
                alert('Facebook SDK returned an error: ' . $e->getMessage(), 'danger');
                return redirect(route('backend.content.news.edit', [$model->id]));
            }
            $graphNode = $response->getGraphNode();
            if (isset($graphNode['id'])) {
                $model->fbid = $graphNode['id'];
                $model->save();
                alert('Wpis został opublikowany na Facebook, id: ' . $graphNode['id'], 'success');
            } else {
                alert('Publikacja wpisu nie powiodła się!', 'danger');
            }
        } else {
            alert('Nie udało się pobrac tokenu fanpage!', 'danger');
        }
        return redirect(route('backend.content.news.edit', [$model->id]));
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
