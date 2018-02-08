<?php

namespace App\Listeners;

use App\Services\DomainLocale;
use App\Services\Grants;
use Carbon\Carbon;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

/**
 * Class AuthListener
 * @package App\Listeners
 */
class AuthListener
{
    /**
     * @var Grants
     */
    private $grants;

    /**
     * @var DomainLocale
     */
    private $domainLocale;

    /**
     * Create the event listener.
     *
     * @param Grants $grants
     * @param DomainLocale $domainLocale
     */
    public function __construct(Grants $grants, DomainLocale $domainLocale)
    {
        $this->grants = $grants;
        $this->domainLocale = $domainLocale;
    }

    /**
     * Handle the event.
     *
     * @param  Login  $event
     * @return void
     */
    public function onLogin(Login $event)
    {
        $user = $event->user;

        if ($user instanceof \App\BackendUser) {
            $this->grants->load($user);
            $this->domainLocale->load($user);
            $user->logged_at = Carbon::now();
            $user->save();

            if (! session()->get('domains') || ! session()->get('locales')) {
                \Auth::logout();
            }
        }
    }

    /**
     * @param Logout $event
     */
    public function onLogout(Logout $event)
    {
        $user = $event->user;

        if ($user instanceof \App\BackendUser) {
            $this->grants->forget();
            $this->domainLocale->forget();
        }
    }
}
