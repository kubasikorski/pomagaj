<?php

namespace Modules\CRM\Http\Controllers\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\Transactions;
use App\User;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        $transactions = Transactions::where('kid_id', $kid->id)->orderBy('data_operacji')->get();
        return self::display('crm::frontend.parent-area.index',
            [
                'kid' => $kid,
                'transactions' => $transactions
            ]);
    }

}
