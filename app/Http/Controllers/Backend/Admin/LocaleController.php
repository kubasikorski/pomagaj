<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Backend\Controller;
use App\Locale;
use Illuminate\Http\Request;

/**
 * Class LocaleController
 * @package App\Http\Controllers\Backend\Admin
 */
class LocaleController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->grant('backend-locale-index');

        return view('backend.admin.locale.index', [
            'list' => Locale::get(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->grant('backend-locale-create');

        return view('backend.admin.locale.create', [
            'model' => new Locale(),
        ]);
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->grant('backend-locale-create');

        $this->_validate($request);

        /** @var Locale $model */
        $model = Locale::create($request->all());

        alert('alert-created', 'success');

        return $this->redirectBack('backend.admin.locale', $model);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->grant('backend-locale-update');

        return view('backend.admin.locale.edit', [
            'model' => Locale::findOrFail($id),
        ]);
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
        $this->grant('backend-locale-update');

        /** @var Locale $model */
        $model = Locale::findOrFail($id);

        $this->_validate($request, $model->id);

        $model->update($request->all());

        alert('alert-updated', 'success');

        return $this->redirectBack('backend.admin.locale', $model);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->grant('backend-locale-delete');

        Locale::findOrFail($id)->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend.admin.locale.index'));
    }

    /**
     * @param Request $request
     * @param null $id
     */
    protected function _validate(Request $request, $id = null)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:locales,code'.($id ? ','.$id : ''),
        ]);
    }
}
