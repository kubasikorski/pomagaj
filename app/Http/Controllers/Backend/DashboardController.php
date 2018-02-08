<?php

namespace App\Http\Controllers\Backend;

use App\Services\DomainLocale;

/**
 * Class DashboardController
 * @package App\Http\Controllers\Backend
 */
class DashboardController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show()
    {
        return view('backend.dashboard');
    }

    /**
     * @param DomainLocale $domainLocale
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function domain(DomainLocale $domainLocale, $id)
    {
        if ($domainLocale->changeDomain(\Auth::user(), $id)) {
            alert('alert-domain-change-success', 'success');
        } else {
            alert('alert-domain-change-error', 'danger');
        }

        return redirect(route('backend.dashboard.show'));
    }

    /**
     * @param DomainLocale $domainLocale
     * @param $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function locale(DomainLocale $domainLocale, $id)
    {
        if ($domainLocale->changeLocale($id)) {
            alert('alert-locale-change-success', 'success');
        } else {
            alert('alert-locale-change-error', 'danger');
        }

        return redirect(route('backend.dashboard.show'));
    }
}