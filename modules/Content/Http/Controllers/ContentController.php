<?php

namespace Modules\_MODULE_\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\_MODULE_\Entities\_ENTITY_;

/**
 * Class _ENTITY_Controller
 * @package Modules\_MODULE_\Http\Controllers
 */
class _ENTITY_Controller extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('_module_-_entity_-index');

        return view('content::backend.tree.index', [
            'list' => _ENTITY_::all()
        ]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $this->grant('_module_-_entity_-create');

        return view('content::backend.tree.create', $this->_view(new _ENTITY_()));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->grant('_module_-_entity_-create');

        $this->_validate($request);

        /** @var _ENTITY_ $model */
        $model = _ENTITY_::create($request->all());

        alert('alert-created', 'success');

        return $this->redirectBack('backend._module_._entity_', $model);
    }

    /**
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $this->grant('_module_-_entity_-update');

        $model = _ENTITY_::findOrFail($id);

        return view('_module_::backend._entity_.edit', $this->_view($model));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->grant('_module_-_entity_-update');

        $this->_validate($request);

        /** @var _ENTITY_ $model */
        $model = _ENTITY_::findOrFail($id);

        $model->update($request->all());

        alert('alert-updated', 'success');

        return $this->redirectBack('backend._module_._entity_', $model);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $this->grant('_module_-_entity_-delete');

        _ENTITY_::findOrFail($id)->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend._module_._entity_.index'));
    }

    /**
     * @param $model
     * @return array
     */
    protected function _view($model)
    {
        return [
            'model' => $model,
        ];
    }

    /**
     * @param Request $request
     * @param null $id
     */
    protected function _validate(Request $request, $id = null)
    {
        $request->validate([

        ]);
    }
}
