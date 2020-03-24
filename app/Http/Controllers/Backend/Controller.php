<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Class Controller
 * @package App\Http\Controllers\Backend
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function grant($name)
    {
        if (! app(\App\Services\Grants::class)->isGranted($name)) {
            abort(401);
        }
    }

        public function isGranted($name)
    {
        return app(\App\Services\Grants::class)->isGranted($name);
    }

    /**
     * @param string $route
     * @param object $model
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function redirectBack($route, $model)
    {
        $back = request()->get('_back', 'edit');

        session()->put('_back', $back);

        return redirect($back == 'edit' ? route($route.'.'.$back, $model->id) : route($route.'.'.$back));
    }
}
