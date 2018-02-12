<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;

/**
 * Class ListController.
 * @package Modules\CRM\Http\Controllers\Backend\Transactions
 */
class ListController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $this->grant('crm-transactions-list');
        return view('crm::backend.transactions.list.index', [

        ]);
    }

}
