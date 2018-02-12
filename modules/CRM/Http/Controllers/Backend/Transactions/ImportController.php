<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\ImportList;

/**
 * Class ImportController.
 * @package Modules\CRM\Http\Controllers\Backend\Transactions
 */
class ImportController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $importList = ImportList::orderBy('import_date', 'DESC')->get();
        $this->grant('crm-transactions-import');
        return view('crm::backend.transactions.import.index', [
            'importList' => $this->processFiles($importList)
        ]);
    }

    /**
     * @param $files
     * @return array
     */
    private function processFiles($files)
    {
        if (isset($files) && is_array($files) && count($files) > 0) {
            foreach ($files as $key => $file) {
                $files[$key] = str_replace('import/', '', $file);
            }
        }
        return $files;
    }

    /**
     * @param $file
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function confirm($file)
    {
        $this->grant('crm-transactions-import');
        return view('crm::backend.transactions.import.confirm', [
            'file' => $file,
            'data' => $this->readXLS($file)
        ]);
    }


    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function upload(Request $request)
    {
        $this->grant('crm-transactions-import');
        $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx',
        ]);
        $oriname = $request->import_file->getClientOriginalName();
        //        $oriname = str_replace('.' . $request->import_file->extension(), '', $oriname);
        //        $filename = str_slug($oriname) . '-' . \Carbon\Carbon::now()->toDateString() . '.xls';
        $import_hash = uniqid();
        $storeFile = $request->import_file->storeAs('import', $import_hash . '.xls');
        //
        $ImportList = new ImportList();
        $ImportList->orig_file_name = $oriname;
        $ImportList->storage_file_name = $import_hash . '.xls';
        $ImportList->import_hash = $import_hash;
        $ImportList->import_date = \Carbon\Carbon::now();
        $ImportList->user_id = \Auth::user()->id;
        $ImportList->is_processed = false;
        $ImportList->save();
        //
        alert('Plik został poprawnie wczytany', 'success');
        return redirect(route('backend.crm.transactions.import.confirm', $ImportList->storage_file_name));
    }

    /**
     * @param $file
     * @return mixed
     */
    private function readXLS($file)
    {
        $reader = \Excel::selectSheets('Arkusz1')->load(storage_path() . '/app/import/' . $file);
        $results = $reader->noHeading()->get()->toArray();
        return $results;
    }

    public function make($file)
    {


    }
    //
}
