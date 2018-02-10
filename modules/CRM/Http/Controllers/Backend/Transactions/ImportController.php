<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;

/**
 * Class ImportController.
 * @package Modules\CRM\Http\Controllers\Backend\Transactions
 */
class ImportController extends Controller
{
    public function index()
    {
        $this->grant('crm-transactions-import');
        return view('crm::backend.transactions.import.index', [
        ]);
    }
}
