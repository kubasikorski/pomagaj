<?php

namespace App\Http\Middleware\Frontend;

use App\Http\Controllers\Frontend\Auth\LoginController;
use Closure;

/**
 * Class ImportMaintenance
 *
 * Dopóki istnieje niepotwierdzony import transakcji (import_list.is_confirmed = false),
 * zalogowani użytkownicy strefy rodzica widzą ekran oczekiwania zamiast właściwej strony.
 * Sesja zostaje zachowana - po potwierdzeniu importu wystarczy odświeżyć stronę.
 *
 * @package App\Http\Middleware\Frontend
 */
class ImportMaintenance
{
    /**
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!LoginController::hasUnconfirmedImports()) {
            return $next($request);
        }

        $message = 'Trwa aktualizacja subkont ... spróbuj za chwilę.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 503, ['Retry-After' => 60]);
        }

        return response(LoginController::maintenanceView(), 503)
            ->header('Retry-After', 60)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
