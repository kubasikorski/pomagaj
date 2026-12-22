<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;


/**
 * Class ImportController.
 * @package Modules\CRM\Http\Controllers\Backend\Transactions
 */
class SqlImportController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function import()
    {
//        \Artisan::call("crm:import:transactions");
        alert('Import starej bazy niedostępny!', 'danger');
        //
//        alert('Import został wykonany!', 'success');
        return redirect(route('backend.crm.transactions.import.index'));
    }

    //
}
