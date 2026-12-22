<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Modules\Content\Http\Controllers\Frontend\TreeController;
use Modules\Content\Http\Controllers\Frontend\SidebarController;
use Modules\CRM\Entities\ImportList;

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

    use AuthenticatesUsers {
        login as traitLogin;
    }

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
        if (self::hasUnconfirmedImports()) {
            return self::maintenanceView();
        }

        return self::display('frontend.auth.login', self::pageData());
    }

    /**
     * Ekran "trwa aktualizacja subkont" - używany też przez middleware ImportMaintenance.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public static function maintenanceView()
    {
        return self::display('frontend.auth.maintenance', self::pageData());
    }

    /**
     * Wspólne dane strony logowania (węzeł 27).
     *
     * @return array
     */
    protected static function pageData()
    {
        $node = TreeController::getNode(27);
        $SidebarController = new SidebarController();

        return [
            'node' => $node,
            'breadcrumbs' => TreeController::getBreadcrumbs($node),
            'content' => TreeController::getContent($node, null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => TreeController::getTop()
        ];
    }

    /**
     * Blokada logowania również dla POST /login (żeby nie dało się obejść ekranu).
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function login(Request $request)
    {
        if (self::hasUnconfirmedImports()) {
            return redirect(route('frontend.login', ['pl']));
        }

        return $this->traitLogin($request);
    }

    /**
     * Czy istnieje jakikolwiek import transakcji niepotwierdzony przez operatora.
     *
     * @return bool
     */
    public static function hasUnconfirmedImports()
    {
        return ImportList::where(function ($query) {
            $query->where('is_confirmed', false)->orWhereNull('is_confirmed');
        })->exists();
    }
}
