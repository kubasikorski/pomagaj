<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\Content;
use Modules\Content\Entities\Tree;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class ContentController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index($tree_id = null)
    {
        $this->grant('content-content-index');

        return view('content::backend.content.index', $this->_view($tree_id));
    }

    /**
     * @param int $tree_id
     * @param string $type
     * @param string $space
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function create($tree_id, $type, $space)
    {
        $this->grant('content-content-create');

        /** @var Content $model */
        $model = new Content();
        $model->tree_id = $tree_id;
        $model->type = $type;
        $model->space = $space;
        $model->position = Content::whereTreeId($tree_id)->max('position') + 1;
        $model->save();

        alert('alert-created', 'success');

        return redirect(route('backend.content.content.edit', [$tree_id, $model->id]));
    }

    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($tree_id, $id)
    {
        $this->grant('content-content-update');

        /** @var Content $model */
        $model = Content::findOrFail($id);
        $controller = $model->controller;
        $model = $controller::edit($model);

        return view('content::backend.content.index', $this->_view($tree_id) + [
            'model' => $model
        ]);
    }

    /**
     * @param Request $request
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $tree_id, $id)
    {
        $this->grant('content-content-update');

        /** @var Content $model */
        $model = Content::findOrFail($id);
        $controller = $model->controller;

        $request->validate($controller::validate());

        $model->title = $request->get('title');
        $model->created_at = $request->get('created_at');
        $model->subtitle = $request->get('subtitle');
        $model->content = $request->get('content');
        $model->is_active = $request->get('is_active');
        $model->file_id = $request->get('file_id', null);
        $model->params = $request->get('params');
        $model = $controller::update($model);
        $model->save();

        alert('alert-updated', 'success');

        return redirect(route('backend.content.content.edit', [$tree_id, $model->id]));
    }

    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function duplicate($tree_id, $id)
    {
        $this->grant('content-content-create');

        /** @var Content $model */
        $model = Content::findOrFail($id);

        /** @var Content $duplicate */
        $duplicate = $model->replicate(['is_active']);
        $duplicate->push();

        foreach ($model->files as $position => $file) {
            $duplicate->files()->attach(
                $file->id,
                [
                    'position'   => $file->pivot->position,
                    'title'      => $file->pivot->title,
                    'link_title' => $file->pivot->link_title,
                    'link_url'   => $file->pivot->link_url,
                ]
            );
        }

        alert('alert-created', 'success');

        return redirect(route('backend.content.content.edit', [$tree_id, $duplicate->id]));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Translation\Translator|string
     */
    public function position(Request $request)
    {
        $this->grant('content-content-position');

        foreach ($request->get('position', []) as $position => $id) {
            Content::whereId($id)->update([
                'position' => $position,
            ]);
        }

        return gt('alert-position');
    }

    public function status($id, $is_active)
    {
        $this->grant('content-content-update');

        /** @var Content $model */
        $model = Content::findOrFail($id, ['id', 'is_active']);
        $model->is_active = $is_active;
        $model->save();

        return $model->is_active;
    }

    /**
     * @param int $tree_id
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($tree_id, $id)
    {
        $this->grant('content-content-delete');

        Content::findOrFail($id)->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend.content.content.index', $tree_id));
    }

    /**
     * @param null|int $tree_id
     * @return array
     */
    protected function _view($tree_id)
    {
        $tree = Tree::domainLocale()->defaultOrder();
        if ($this->isGranted('content-tree-allnodes')) {
        } else {
            if ($this->isGranted('content-tree-elearning')) {
                $tree = $tree->whereDescendantOrSelf(Tree::ELEARNING_NODE)->orWhereAncestorOf(Tree::ELEARNING_NODE);
            } else {
                $tree = $tree->where('id',0);
            }
        }
        $tree = $tree->get(['id', 'title', '_lft', '_rgt', 'parent_id', 'is_active', 'is_visible', 'is_home'])->toTree();
        $data = [
            'tree' => $tree
        ];

        /** @var Tree $node */
        if ($node = Tree::domainLocale()->find($tree_id)) {
            $template = collect(config('content.templates'))->first(
                function ($item) use ($node) {
                    return $item['slug'] == $node->template;
                }
            );
            $contents = [];

            foreach ($template['spaces'] as $space) {
                $contents[$space['slug']] = $node
                    ->contents()
                    ->whereSpace($space['slug'])
                    ->orderBy('position')
                    ->get(['id', 'tree_id', 'type', 'title', 'is_active']);
            }

            $data = array_merge($data, [
                'node'     => $node,
                'types'    => config('content.types'),
                'template' => $template,
                'contents' => $contents,
            ]);
        }

        return $data;
    }
}
