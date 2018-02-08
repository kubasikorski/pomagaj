<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('crm-kids-index');
        return view('crm::backend.kids.index', [
            'list' => Kids::get(),
        ]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $this->grant('crm-kids-create');
        return view('crm::backend.kids.create', [
            'model' => new Kids(),
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->grant('crm-kids-create');
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        /** @var Kids $model */
        $model = new Kids();
        $model->fill(array_merge($request->all(), [
        ]))->save();
        alert('Wpis został utworzony!', 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

    /**
     * @param DomainLocale $domainLocale
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $this->grant('crm-kids-update');

        /** @var Kids $model */
        $model = Kids::findOrFail($id);
        return view('crm::backend.kids.edit', [
            'model' => $model,
        ]);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->grant('crm-kids-update');
        /** @var Kids $model */
        $model = Kids::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            //'username' => 'required|unique:backend_users,username,'.$model->id,
        ]);

        $model->update($request->all());
        alert('Wpis został zaktualizowany', 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function password(Request $request, $id)
    {
        $this->grant('crm-kids-update');

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        /** @var Kids $model */
        $model = Kids::findOrFail($id);
        $model->update(['password' => bcrypt($request->get('password'))]);

        alert('Wpis został zaktualizowany', 'success');

        return redirect(route('backend.crm.kids.edit', $model->id));
    }


    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $this->grant('crm-kids-delete');
        Kids::findOrFail($id, ['id'])->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.crm.kids.index'));
    }
}
