<?php

namespace Modules\Content\Http\Controllers\Types;

use Illuminate\Http\Request;
use Modules\Content\Emails\ComponentContactFormMail;
use App\Rules\GCaptcha;
/**
 * Class ComponentContactFormController
 * @package Modules\Content\Http\Controllers\Types
 */
class ComponentContactFormController extends DefaultController
{
    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
            'g-recaptcha-response' => ['required', new GCaptcha],
        ]);

        \Mail::to('fundacja@pomagaj.org.pl', 'Fundacja Dzieciom Pomagaj')->send(new ComponentContactFormMail($request->all()));

        return redirect()->back()->with('sent', true);
    }

    private function validateCaptcha($gresponse)
    {

    }

}