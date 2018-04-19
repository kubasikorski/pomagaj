<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Modules\Content\Http\Controllers\Frontend\TreeController;
use Modules\Content\Http\Controllers\Frontend\SidebarController;
/**
 * Class ResetPasswordController
 * @package App\Http\Controllers\Frontend\Auth
 */
class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return \Auth::guard('frontend');
    }

    /**
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return \Password::broker('frontend');
    }

    protected function resetPassword($user, $password)
    {
        $user->password = Hash::make($password);
        $user->password_expiration_date = \Carbon\Carbon::now()->addMonth();
        $user->setRememberToken(Str::random(60));
        $user->save();
        event(new PasswordReset($user));
        $this->guard()->login($user);
    }

    /**
     * @param Request $request
     * @param null $token
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showResetForm(Request $request, $token = null)
    {
        $TreeController = new TreeController();
        $node = $TreeController::getNode(22);
        $breadcrumbs = $TreeController::getBreadcrumbs($node);
        $SidebarController = new SidebarController();
        return self::display('frontend.auth.passwords.reset', [
            'node' => $node,
            'breadcrumbs' => $breadcrumbs,
            'content' => $TreeController::getContent($node, null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => $TreeController::getTop(),
            'token' => $token, 'email' => $request->email
        ]);
    }
}
