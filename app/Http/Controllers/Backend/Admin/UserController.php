<?php

namespace App\Http\Controllers\Backend\Admin;

use App\BackendGrant;
use App\BackendUser;
use App\Domain;
use App\Http\Controllers\Backend\Controller;
use App\Services\DomainLocale;
use Illuminate\Http\Request;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class UserController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('backend-user-index');

        return view('backend.admin.user.index', [
            'list' => BackendUser::where('is_admin', false)->get(),
        ]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $this->grant('backend-user-create');

        return view('backend.admin.user.create', [
            'model' => new BackendUser(),
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->grant('backend-user-create');

        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'email' => 'required|email',
            'username' => 'required|unique:backend_users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        /** @var BackendUser $model */
        $model = new BackendUser();
        $model->fill(array_merge($request->all(), [
            'password' => bcrypt($request->get('password')),
            'is_active' => ($request->get('is_active') == 1 ?? 0),
        ]))->save();

        alert('alert-created', 'success');

        return redirect(route('backend.admin.user.edit', $model->id));
    }

    /**
     * @param DomainLocale $domainLocale
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(DomainLocale $domainLocale, $id)
    {
        $this->grant('backend-user-update');

        /** @var BackendUser $model */
        $model = BackendUser::findOrFail($id);

        //$grant_ids = array_keys(session()->get('grants'));

        return view('backend.admin.user.edit', [
            'model' => $model,
            'grants' => BackendGrant::module()
                ->granted()
                ->with([
                    'models' => function ($query) {
                        $query->granted();
                    },
                    'models.grants' => function ($query) {
                        $query->granted();
                    },
                ])
                ->orderBy('name')
                ->get(['id', 'name']),
            'model_grants' => $model->grants_array,
            'domains' => Domain::with('locales')->get(['id', 'name']),
            'model_locales' => $domainLocale->getLocalesArray($model),
        ]);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->grant('backend-user-update');

        /** @var BackendUser $model */
        $model = BackendUser::findOrFail($id);

        $request->validate([
            'email' => 'required|email',
            'username' => 'required|unique:backend_users,username,' . $model->id,
        ]);


        $model->update(array_merge($request->all(), [
            'is_active' => ($request->get('is_active') == 1 ?? 0),
        ]));

        alert('alert-updated', 'success');

        return redirect(route('backend.admin.user.edit', $model->id));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function password(Request $request, $id)
    {
        $this->grant('backend-user-update');

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        /** @var BackendUser $model */
        $model = BackendUser::findOrFail($id);
        $model->update(['password' => bcrypt($request->get('password'))]);

        alert('alert-updated', 'success');

        return redirect(route('backend.admin.user.edit', $model->id));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function grants(Request $request, $id)
    {
        $this->grant('backend-user-update');

        /** @var BackendUser $model */
        $model = BackendUser::findOrFail($id);

        if ($model->id != \Auth::id()) {
            $model->grants()->detach();
            $model->grants()->attach($request->get('grant'));

            alert('alert-updated', 'success');
        }

        return redirect(route('backend.admin.user.edit', $model->id));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function domainLocale(Request $request, $id)
    {
        $this->grant('backend-user-update');

        /** @var BackendUser $model */
        $model = BackendUser::findOrFail($id);

        if ($model->id != \Auth::id()) {
            \DB::table('backend_user_locales')->where('user_id', $model->id)->delete();

            foreach ($request->get('locale', []) as $domain_id => $locales) {
                foreach ($locales as $locale_id) {
                    \DB::table('backend_user_locales')->insert(
                        [
                            'user_id' => $model->id,
                            'domain_id' => $domain_id,
                            'locale_id' => $locale_id,
                        ]
                    );
                }
            }

            alert('alert-updated', 'success');
        }

        return redirect(route('backend.admin.user.edit', $model->id));
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $this->grant('backend-user-delete');

        BackendUser::findOrFail($id, ['id'])->delete();

        alert('alert-deleted', 'success');

        return redirect(route('backend.admin.user.index'));
    }
}
