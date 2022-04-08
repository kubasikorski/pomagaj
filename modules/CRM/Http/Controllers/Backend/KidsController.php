<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\Content\Entities\Tree;
use App\User;
use Spatie\Activitylog\Models\Activity;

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
        $model = Kids::get();
        activity()->log('kids index');
        return view('crm::backend.kids.index', [
            'list' => $model,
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
            'surname' => 'required',
            'email' => 'required|email',
        ]);

        /** @var Kids $model */
        $model = new Kids();
        $model->fill(array_merge($request->all(), [
        ]))->save();

        $createUser = $this->createUser($model);

        alert('Wpis został utworzony! - Login: ' . $createUser['login'] . ' / Hasło: ' . $createUser['password'], 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

    public function createUser(Kids $model)
    {
        $login = str_slug($model->name . ' ' . $model->surname);
        $sub = '';
        while ($this->checkLoginFree($login . $sub) == false) {
            if ($sub == '') {
                $sub = 1;
            } else {
                $sub++;
            }
        }
        //
        $password = uniqid();
        $user = new User();
        $user->name = $model->name . ' ' . $model->surname;
        $user->login = $login . $sub;
        $user->email = $model->email;
        $user->kid_id = $model->id;
        $user->password = bcrypt($password);
        $user->password_expiration_date = \Carbon\Carbon::now()->addMonth();
        $user->save();



        return ['login' => $user->login, 'password' => $password, 'id' => $user->id];
    }

    private function checkLoginFree($login)
    {
        $login = User::where('login', $login)->first(['id']);
        return (isset($login->id) ? false : true);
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
        $elearning_node = Tree::findOrFail(Tree::ELEARNING_NODE);
        return view('crm::backend.kids.edit', [
            'model' => $model,
            'elearning_node'=>$elearning_node
        ]);
    }

    public function show($id)
    {
        $this->grant('crm-kids-index');
        /** @var Kids $model */
        $model = Kids::findOrFail($id);
        activity()->performedOn($model)->log('kid show');
        return view('crm::backend.kids.show', [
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
            'email' => 'email',
            //'username' => 'required|unique:backend_users,username,'.$model->id,
        ]);


        $model->update($request->all());

        if($request->get('email')!=''){
            $User = User::where('kid_id',$id)->first();
            $User->email = $request->get('email');
            $User->save();
        }

        alert('Wpis został zaktualizowany', 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function resetPassword(Request $request, $id)
    {
        $this->grant('crm-kids-update');

        /** @var Kids $model */
        $model = Kids::findOrFail($id);
        if ($request->get('change_password_protection') == '1') {
            $request->validate([
                'password' => 'required|min:6|confirmed',
            ]);
            $model->user->update([
                'password' => bcrypt($request->get('password')),
                'password_expiration_date' => \Carbon\Carbon::now()->addMonth(),
                'is_active' => ($request->get('is_active') == '1' ?? 0)
            ]);
            alert('Hasło zostało zmienione', 'success');
        }else {
            $model->user->update([
                'is_active' => ($request->get('is_active') == '1' ?? 0),
                'password_expiration_date' => $request->get('password_expiration_date')
            ]);
            alert('Wpis został zaktualizowany', 'success');
        }

        $model->statement_date = $request->get('statement_date');
        $model->save();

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
