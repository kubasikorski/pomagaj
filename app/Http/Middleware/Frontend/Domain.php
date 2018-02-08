<?php

namespace App\Http\Middleware\Frontend;

use Closure;
use Modules\Content\Entities\Tree;

/**
 * Class Domain
 * @package App\Http\Middleware\Frontend
 */
class Domain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        //session()->forget('domain');
        //session()->forget('locales');

        if (session('domain.domain') != $request->getHost()) {
            /** @var \App\Domain $domain */
            $domain = \App\Domain::where('is_active', '1')->where(function ($query) use ($request) {
                $query
                    ->whereRaw("CONCAT(',', subdomains, ',') LIKE '%,{$request->getHost()},%'")
                    ->orWhere('domain', $request->getHost());
            })->whereHas('locales', function ($query) {
                $query
                    ->where('locales.is_active', 1)
                    ->where('domain_locales.is_active', 1);
            })->first(['id', 'name', 'domain', 'subdomains']);

            if ($domain) {
                if ($domain->domain != $request->getHost()) {
                    return redirect()->away('http://'.$domain->domain);
                }

                $locales = $domain
                    ->locales()
                    ->where('domain_locales.is_active', 1)
                    ->where('domain_locales.is_visible', 1)
                    ->get(['locales.id', 'locales.code', 'locales.name'])
                    ->keyBy('code');

                session()->put('domain', $domain->toArray());
                session()->put('locales', $locales->toArray());
            }
        }

        if (session()->has('domain')) {
            return $next($request);
        }

        return abort(404);
    }
}
