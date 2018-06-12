<?php

namespace Modules\Content\Http\Controllers\Types;

use Illuminate\Http\Request;
use Modules\Content\Emails\ComponentContactFormMail;

/**
 * Class ComponentContactFormController
 * @package Modules\Content\Http\Controllers\Types
 */
class ComponentContactFormController  extends DefaultController
{
    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email'      => 'required|email',
            'message'    => 'required',
        ]);

        \Mail::to('kuba.sikorski+cf@gmail.com', 'Fundacja Dziecom Pomagaj')->queue(new ComponentContactFormMail($request->all()));

        return redirect()->back()->with('sent', true);
    }
}