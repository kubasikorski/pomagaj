<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Transactions;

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
        set_time_limit(2000);
        $wpisy = \DB::connection('import')->table('transakcje')->where('dotyczy', '>', '0')->orderBy('Id_trans', 'DESC')->get();
        foreach ($wpisy as $item) {
            if ($item->Id_trans_powiazanej > 0) {
                $powiazana = \DB::connection('import')->table('transakcje_wyciag')->where('id', $item->Id_trans_powiazanej)->first();
            } else {
                unset($powiazana);
            }
            $Transactions = Transactions::firstOrNew(['id' => $item->Id_trans]);
            $Transactions->id = $item->Id_trans;
            $Transactions->import_id = 1;
            $Transactions->wplata = $item->Przychod;
            $Transactions->dowod_ksiegowy = (isset($powiazana->wyciag_pozycja) ? $powiazana->wyciag_pozycja : null);
            $Transactions->tytulem = (isset($powiazana->tytulem) ? $powiazana->tytulem : $item->Nr_faktury);
            $Transactions->wyplata = $item->Rozchod;
            $Transactions->kid_id = ($item->Dotyczy > 0 ? $item->Dotyczy : null);
            $Transactions->kontrahent = strip_tags($item->Kto);
            // jesli data ma kropki
            $dataExplode = explode('.', $item->Data);
            if (isset($dataExplode[0]) && isset($dataExplode[1]) && isset($dataExplode[2])) {
                $Transactions->data_operacji = $dataExplode[2] . '-' . $dataExplode[1] . '-' . $dataExplode[0];
            } else {
                $Transactions->data_operacji = \Carbon\Carbon::parse($item->Data);
            }

            $Transactions->save();
        }
        //
        alert('Import został wykonany!', 'success');
        return redirect(route('backend.crm.transactions.import.index'));
    }

    //
}
