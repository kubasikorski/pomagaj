<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Modules\Content\Http\Controllers\Frontend\TreeController;
use Modules\Content\Http\Controllers\Frontend\SidebarController;

/**
 * Class LoginController
 * @package App\Http\Controllers\Backend\Auth
 */
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/pl/parent-area/index';

    /**
     * Create a new controller instance.
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'login';
    }

    protected function credentials(Request $request)
    {
        return [
            'login' => $request->{$this->username()},
            'password' => $request->password,
            'is_active' => '1',
        ];
    }

    /**
     * @return \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return \Auth::guard('frontend');
    }

    protected function authenticated(Request $request, $user)
    {

        $expiredPassword = $this->expiredPassword($user);
        if ($expiredPassword) {
            return $expiredPassword;
        }

        $newRulesRedirect = $this->newRulesRedirect($user);
        if ($newRulesRedirect) {
            return $newRulesRedirect;
        }


        //return redirect()->intended($this->redirectPath());
        return redirect(route('frontend.parent-area.index', ['pl']));
    }

    public function newRulesRedirect($user)
    {
        $date = '2020-02-01';
        $now = \Carbon\Carbon::now();
        //
        $newRulesDate = \Carbon\Carbon::parse($date.' 00:00:00');
        $diffInDays = $now->diffInHours($newRulesDate,false);
        if ($diffInDays < 0 && !$user->kid->HasAcceptedRegulations) {
            return redirect(route('frontend.parent-area.new-regulations', ['pl']))->with('status', 'Zapoznaj się z zapisami nowego regulaminu');
        }
    }

    public function expiredPassword($user)
    {
        $now = \Carbon\Carbon::now();
        $diffInDays = $now->diffInHours(\Carbon\Carbon::parse($user->password_expiration_date . ' 23:59:59'), false);
        if ($diffInDays < 0) {
            auth()->logout();
            return redirect(route('frontend.password.request', ['pl']))->with('status', 'Twoje hasło utraciło ważność, użyj opcji resetowania hasła');
        } else {
            return false;
        }
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        $node = TreeController::getNode(27);
        $breadcrumbs = TreeController::getBreadcrumbs($node);
        $SidebarController = new SidebarController();
        return self::display('frontend.auth.login', [
            'node' => $node,
            'breadcrumbs' => $breadcrumbs,
            'content' => TreeController::getContent($node, null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => TreeController::getTop()
        ]);

    }
}
