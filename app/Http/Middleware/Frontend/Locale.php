<?php

namespace App\Http\Middleware\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Closure;

/**
 * Class Locale
 * @package App\Http\Middleware\Frontend
 */
class Locale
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
        $lang = $request->segment(1, config('app.locale'));

        if (array_key_exists($lang, session('locales'))) {
            Controller::setLang($lang);

            return $next($request);
        }

        return abort(404);
    }
}