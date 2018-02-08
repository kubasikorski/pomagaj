<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;

/**
 * Class ProfileController.
 * @package App\Http\Controllers\Backend
 */
class ProfileController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit()
    {
        return view('backend.profile.edit', [
            'model' => \Auth::user(),
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request)
    {
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'username' => 'required|unique:backend_users,username,'.$request->user()->id,
            'email'    => 'required|email',
        ]);

        $request->user()->update($request->all());

        alert('alert-updated', 'success');

        return redirect(route('backend.profile.edit'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function password(Request $request)
    {
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $request->user()->update([
            'password' => bcrypt($request->get('password')),
        ]);

        alert('alert-updated', 'success');

        return redirect(route('backend.profile.edit'));
    }
}
