<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\ImportList;
use Modules\CRM\Entities\Transactions;
use Modules\CRM\Entities\Kids;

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
        $model = ImportList::where('storage_file_name', $file)->firstOrFail();
        $data = $this->readXLS($file);
        $transactions = Transactions::where('import_id', $model->id)->get();

        // Te same kryteria co w make(): pomijamy nagłówek i wiersze bez numeru podopiecznego
        $expectedCount = 0;
        foreach ($data as $key => $item) {
            if ($key > 0 && is_array($item) && ($item[13] ?? '') != '') {
                $expectedCount++;
            }
        }

        return view('crm::backend.transactions.import.confirm', [
            'file' => $file,
            'data' => $data,
            'model' => $model,
            'transactions' => $transactions,
            'expectedCount' => $expectedCount,
            'importedCount' => $transactions->count(),
        ]);
    }

    public function remove($file)
    {
        $this->grant('crm-transactions-import');
        $model = ImportList::where('storage_file_name', $file)->first();
        if ($model) {
            $model->delete();
            alert('Plik został poprawnie usunięty', 'success');
        }else{
            alert('Plik nie został odnaleziony.', 'danger');
        }
        return redirect(route('backend.crm.transactions.import.index'));
    }

    /**
     * Ręczna zmiana statusu potwierdzenia importu przez operatora.
     *
     * @param Request $request
     * @param $file
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setConfirmation(Request $request, $file)
    {
        $this->grant('crm-transactions-import');
        $this->validate($request, [
            'is_confirmed' => 'required|in:0,1',
        ]);

        $model = ImportList::where('storage_file_name', $file)->firstOrFail();
        $model->is_confirmed = (bool) $request->input('is_confirmed');
        $model->save();

        alert('Status potwierdzenia został zapisany.', 'success');
        return redirect(route('backend.crm.transactions.import.confirm', $model->storage_file_name));
    }

    public function revert($file)
    {
        $this->grant('crm-transactions-import');
        $model = ImportList::where('storage_file_name', $file)->first();
        if ($model) {
            $model->is_processed = false;
            $model->save();
            Transactions::where('import_id', $model->id)->delete();
            alert('Operacje zostały wycofane', 'success');
            return redirect(route('backend.crm.transactions.import.confirm', $model->storage_file_name));
        }else{
            alert('Plik nie został odnaleziony.', 'danger');
            return redirect(route('backend.crm.transactions.import.index'));
        }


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
        $import = ImportList::where('storage_file_name', $file)->firstOrFail();
        $feed = $this->readXLS($file);
        foreach ($feed as $key => $item) {
            if ($key > 0 && $item[13] != '') {
                $Transactions = Transactions::firstOrNew(['data_operacji' => $item['4'],'dowod_ksiegowy' => $item['8']]);
                $kid_id = Kids::where('accountant_number', trim($item[13]))->first();
                $Transactions->kid_id = (isset($kid_id) ? $kid_id->id : null);
                $Transactions->import_id = $import->id;
                $Transactions->wplata = $item[9];
                $Transactions->wyplata = $item[10];
                $Transactions->tytulem = $item[6];
                $Transactions->podopieczny = $item[13];
                $Transactions->kontrahent = $item[14];
                $Transactions->kategoria = $item[11];
                $Transactions->save();
            }
        }
        $import->is_processed = true;
        $import->save();
        alert('Import został wykonany!', 'success');
        return redirect(route('backend.crm.transactions.import.index'));
    }
    //
}
