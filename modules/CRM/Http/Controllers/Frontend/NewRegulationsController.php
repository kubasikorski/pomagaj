<?php

namespace Modules\CRM\Http\Controllers\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\Content\Http\Controllers\Frontend\TreeController;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class NewRegulationsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function showRegulations()
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        return self::display('crm::frontend.parent-area.new-regulations.index',
            [
                'kid' => $kid,
                'top' => TreeController::getTop()
            ]);
    }

    public function showStatement(){
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        return self::display('crm::frontend.parent-area.new-regulations.statement',
            [
                'kid' => $kid,
                'top' => TreeController::getTop()
            ]);
    }

    public function acceptRegulations()
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        $kid->regulations_accept_date = \Carbon\Carbon::now();
        $kid->save();
        return redirect(route('frontend.parent-area.new-regulations-statement', ['pl']));
    }

}
