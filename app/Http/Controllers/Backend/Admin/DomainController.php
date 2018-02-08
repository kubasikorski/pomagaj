<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Domain;
use App\Http\Controllers\Backend\Controller;
use App\Locale;
use Illuminate\Http\Request;

/**
 * Class DomainController
 * @package App\Http\Controllers\Backend\Admin
 */
class DomainController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->grant('backend-domain-index');

        return view('backend.admin.domain.index', [
            'list' => Domain::get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->grant('backend-domain-create');

        return view('backend.admin.domain.create', $this->_view(new Domain()));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->grant('backend-domain-create');

        $this->_validate($request);

        /** @var Domain $model */
        $model = Domain::create($request->all());
        $this->_locales($request, $model);

        alert('alert-created', 'success');

        return $this->redirectBack('backend.admin.domain', $model);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->grant('backend-domain-update');

        /** @var Domain $model */
        $model = Domain::findOrFail($id);

        return view('backend.admin.domain.edit', $this->_view($model));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->grant('backend-domain-update');

        /** @var Domain $model */
        $model = Domain::findOrFail($id);

        $this->_validate($request, $model->id);

        $model->update($request->all());
        $this->_locales($request, $model);

        alert('alert-updated', 'success');

        return $this->redirectBack('backend.admin.domain', $model);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->grant('backend-domain-delete');

        Domain::findOrFail($id)->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend.admin.domain.index'));
    }

    /**
     * @param Domain $model
     * @return array
     */
    protected function _view(Domain $model)
    {
        return [
            'model'   => $model,
            'locales' => Locale::active()->get(),
        ];
    }

    /**
     * @param Request $request
     * @param null $id
     */
    protected function _validate(Request $request, $id = null)
    {
        $request->validate([
            'name'   => 'required',
            'domain' => 'required|unique:domains,domain'.($id ? ','.$id : ''),
        ]);
    }

    /**
     * @param Request $request
     * @param Domain $model
     */
    protected function _locales(Request $request, Domain $model)
    {
        $model->locales()->detach();

        foreach ($request->get('locale', []) as $id => $v) {
            if (isset($v['is_active'])) {
                $model->locales()->attach($id, [
                    'is_active' => 1,
                    'is_visible' => isset($v['is_visible']) ? $v['is_visible'] : 0,
                ]);
            }
        }
    }
}
