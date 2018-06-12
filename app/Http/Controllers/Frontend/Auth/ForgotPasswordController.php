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
    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->middleware('guest');
    }

    /**
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return \Password::broker('frontend');
    }

//    public function sendResetLinkEmail()
//    {
//        $this->validate($this->request, ['email' => 'required']);
//
//        // We will send the password reset link to this user. Once we have attempted
//        // to send the link, we will examine the response then see the message we
//        // need to show to the user. Finally, we'll send out a proper response.
//        $response = $this->broker()->sendResetLink(
//            $this->request->only('email')
//        );
//
//
//
//        // If an error was returned by the password broker, we will get this message
//        // translated so we can notify a user of the problem. We'll redirect back
//        // to where the users came from so they can attempt this process again.
//        return back()->withErrors(
//            ['username' => trans('passwords.username')]
//        );
//    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        $node = TreeController::getNode(27);
        $breadcrumbs = TreeController::getBreadcrumbs($node);
        $SidebarController = new SidebarController();
        return self::display('frontend.auth.passwords.email', [
            'node' => $node,
            'breadcrumbs' => $breadcrumbs,
            'content' => TreeController::getContent($node, null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => TreeController::getTop()
        ]);
    }
}
