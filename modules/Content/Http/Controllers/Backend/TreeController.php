<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\Tree;

/**
 * Class TreeController
 * @package Modules\Content\Http\Controllers
 */
class TreeController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('content-tree-index');

        return view('content::backend.tree.index', $this->_view(new Tree()));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function create()
    {
        return redirect(route('backend.content.tree.index'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->grant('content-tree-create');

        $this->_validate($request);

        /** @var Tree $model */
        $model = Tree::create($request->all());

        // set parent
        if ($parent = Tree::find($request->get('parent_id'))) {
            $model->appendToNode($parent)->save();
        }

        alert('alert-created', 'success');

        return $this->redirectBack('backend.content.tree', $model);
    }

    /**
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $this->grant('content-tree-update');

        $model = Tree::findOrFail($id);

        return view('content::backend.tree.edit', $this->_view($model));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->grant('content-tree-update');

        $this->_validate($request);

        /** @var Tree $model */
        $model = Tree::findOrFail($id);

        if ($request->get('parent_id')) {
            if ($request->get('parent_id') != $model->parent_id && $parent = Tree::find($request->get('parent_id'))) {
                $model->appendToNode($parent);
            }
        } else {
            $model->saveAsRoot();
        }

        $model->update($request->all());

        alert('alert-updated', 'success');

        return $this->redirectBack('backend.content.tree', $model);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $this->grant('content-tree-delete');

        Tree::findOrFail($id)->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend.content.tree.index'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|null|\Symfony\Component\HttpFoundation\Response
     */
    public function position(Request $request)
    {
        $this->grant('content-tree-update');

        /** @var Tree $model */
        if ($model = Tree::findOrFail($request->get('id'))) {
            $diff = $request->get('old_index') - $request->get('new_index');
            if ($diff > 0) {
                $model->up($diff);
            } elseif ($diff < 0) {
                $model->down(abs($diff));
            }

            return response(gt('alert-position-updated'));
        }

        return null;
    }

    /**
     * @param $model
     * @return array
     */
    protected function _view($model)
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
        return [
            'model' => $model,
            'model_parent' => $model->parent,
            'tree' => $tree,
            'templates' => config('content.templates'),
        ];
    }

    /**
     * @param Request $request
     * @param null $id
     */
    protected function _validate(Request $request, $id = null)
    {
        $rules = [
            'title' => 'required',
            'template' => 'required',
        ];

        if ($id && $descendants = Tree::descendantsOf($id)->pluck('id')->all()) {
            $rules['parent_id'] = 'not_in:' . implode(',', $descendants);
        }

        $request->validate($rules);
    }
}
