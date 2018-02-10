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

    public function upload(Request $request)
    {
        $this->grant('crm-transactions-import');
        $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx',
        ]);
        $this->readXLS($request->file('import_file'));
    }

    private function readXLS($file)
    {
        \Excel::selectSheets('Arkusz1')->load($file, function ($reader) {
            $results = $reader->all();
            foreach ($results as $item) {
                dd($item);
            }
        });
    }
}
