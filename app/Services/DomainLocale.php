<?php

namespace App\Services;

use App\BackendUser;
use App\Domain;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class DomainLocale.
 * @package app\Services
 */
class DomainLocale
{
    /**
     * @param BackendUser $user
     */
    public function load(BackendUser $user)
    {
        $user_locales = $this->getLocalesArray($user);


        if ($user_locales) {
            session()->put('user_locales', $user_locales);

            /** @var Collection $domains */
            $domains = Domain::where(
                function ($query) use ($user_locales, $user) {
                    if ($user->is_admin == false) {
                        $query->whereIn('id', array_keys($user_locales));
                    }
                }
            )->get(['id', 'name', 'domain'])->keyBy('id');

            session()->put('domains', $domains->toArray());
            session()->put('domain', $domains->first()->toArray());

            $this->_setLocalesForDomain($user, $domains->first());
        }
    }

    /**
     * @param BackendUser $user
     * @param $id
     * @return bool
     */
    public function changeDomain(BackendUser $user, $id)
    {
        $domain = session()->get('domains.'.$id);

        if ($domain) {
            session()->put('domain', $domain);
            $this->_setLocalesForDomain($user, Domain::findOrFail($domain['id']));

            return true;
        }

        return false;
    }

    /**
     * @param $id
     * @return bool
     */
    public function changeLocale($id)
    {
        $locale = session()->get('locales.'.$id, null);

        if ($locale) {
            session()->put('locale', $locale);

            return true;
        }

        return false;
    }

    /**
     *
     */
    public function forget()
    {
        session()->forget([
            'user_domains',
            'user_locales',
            'domain',
            'locale',
            'domains',
            'locales',
        ]);
    }

    /**
     * @param BackendUser $user
     * @return array
     */
    public function getLocalesArray(BackendUser $user)
    {
        $user_locales = [];

        $locales = $user->is_admin
            ? DB::table('domain_locales')->get(['domain_id', 'locale_id'])
            : DB::table('backend_user_locales')->where('user_id', $user->id)->get(['domain_id', 'locale_id']);

        foreach ($locales as $v) {
            if (array_key_exists($v->domain_id, $user_locales) == false) {
                $user_locales[$v->domain_id] = [];
            }
            array_push($user_locales[$v->domain_id], $v->locale_id);
        }

        return $user_locales;
    }

    /**
     * @param Domain $domain
     */
    protected function _setLocalesForDomain(BackendUser $user, Domain $domain)
    {
        /** @var Collection $locales */
        $locales = $domain->locales()->where(function ($query) use ($domain, $user) {
            if ($user->is_admin == false) {
                $query->whereIn('locales.id', session()->get('user_locales.'.$domain->id));
            }
        })->get(['locales.id', 'name', 'code'])->keyBy('id');

        session()->put('locales', $locales->toArray());
        session()->put('locale', $locales->first()->only(['id', 'name', 'code']));
    }
}
