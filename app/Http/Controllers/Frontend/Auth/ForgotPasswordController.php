<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Modules\Content\Http\Controllers\Frontend\TreeController;
use Modules\Content\Http\Controllers\Frontend\SidebarController;

/**
 * Class ForgotPasswordController
 * @package App\Http\Controllers\Frontend\Auth\
 */
class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return \Password::broker('frontend');
    }


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        $TreeController = new TreeController();
        $node = $TreeController::getNode(27);
        $breadcrumbs = $TreeController::getBreadcrumbs($node);
        $SidebarController = new SidebarController();
        return self::display('frontend.auth.passwords.email', [
            'node' => $node,
            'breadcrumbs' => $breadcrumbs,
            'content' => $TreeController::getContent($node, null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => $TreeController::getTop()
        ]);
    }
}
