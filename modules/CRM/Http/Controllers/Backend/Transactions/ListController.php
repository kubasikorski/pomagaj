<?php

namespace Modules\CRM\Http\Controllers\Backend\Transactions;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\Transactions;

/**
 * Class ListController.
 * @package Modules\CRM\Http\Controllers\Backend\Transactions
 */
class ListController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->grant('crm-transactions-list');
        $filter = session('crm.transactions.filter', []);
        $balance = 0;
        if (count($filter) > 0) {
            $list = $this->getList($filter);
            $balance = $this->getBalance($list);
        } else {
            $list = null;
        }
        $kids = Kids::orderBy('surname', 'ASC')->get(['id', 'name', 'surname']);
        return view('crm::backend.transactions.list.index', [
            'list' => $list,
            'kids' => $kids,
            'filter' => $filter,
            'balance' => $balance
        ]);
    }

    /**
     * @param $filter
     * @return mixed
     */
    private function getList($filter){
        return Transactions::where(
            function ($query) use ($filter) {
                $this->filterQuery($query, $filter);
            }
        )->orderBy('data_operacji', 'desc')->get();
    }

    public function getBalance($list)
    {
        $balance = 0;
        foreach ($list as $item) {
            if ($item->wplata > 0) {
                $balance += $item->wplata;
            }
            if ($item->wyplata > 0) {
                $balance -= $item->wyplata;
            }
            $balance = round($balance, 2);
        }
        return number_format($balance, 2, '.', '');
    }

    public function filterQuery(&$query, $filter)
    {
        if (isset($filter['data_operacji_od'])) {
            $query->whereDate('data_operacji', '>=', $filter['data_operacji_od']);
        }
        if (isset($filter['data_operacji_do'])) {
            $query->whereDate('data_operacji', '<=', $filter['data_operacji_do']);
        }
        if (isset($filter['kid_id'])) {
            $query->where('kid_id', $filter['kid_id']);
        }
        if (isset($filter['kontrahent'])) {
            $query->where('kontrahent', 'LIKE', '%' . $filter['kontrahent'] . '%');
        }
        if (isset($filter['tytulem'])) {
            $query->where('tytulem', 'LIKE', '%' . $filter['tytulem'] . '%');
        }

        if (isset($filter['wplata_od'])) {
            $query->where('wplata', '>=', $filter['wplata_od']);
        }
        if (isset($filter['wplata_do'])) {
            $query->where('wplata', '<=', $filter['wplata_do']);
        }
        if (isset($filter['wyplata_od'])) {
            $query->where('wyplata', '>=', $filter['wyplata_od']);
        }
        if (isset($filter['wyplata_do'])) {
            $query->where('wyplata', '<=', $filter['wyplata_do']);
        }
    }

    public function filterSet(Request $request)
    {
        $filter = [];
        foreach ($request->get('filter', []) as $k => $v) {
            if ($v) {
                $filter[$k] = $v;
            }
        }
        session()->put('crm.transactions.filter', $filter);
        return redirect(route('backend.crm.transactions.list.index'));
    }

    public function filterReset()
    {
        session()->forget('crm.transactions.filter');
        return redirect(route('backend.crm.transactions.list.index'));
    }

    public function xlsExport(Request $request){
        $filter = session('crm.transactions.filter', []);
        $list = $this->getList($filter);
        $array = $this->processToArray($list);
        \Excel::create('lista-transakcji', function($excel) use($array) {
            $excel->sheet('Arkusz1', function($sheet) use($array) {
                $sheet->fromArray($array);
            });
        })->export('xls');
    }

    private function processToArray($list){
        $array = [];
        foreach($list as $key=>$item){
            $array[$key] = [];
            $array[$key]['data_operacji'] = $item->data_operacji;
            $array[$key]['podopieczny'] = $item->kid->surname.' '.$item->kid->name;
            $array[$key]['dowod_ksiegowy'] = $item->dowod_ksiegowy;
            $array[$key]['wplata'] = $item->wplata;
            $array[$key]['wyplata'] = $item->wyplata;
            $array[$key]['tytulem'] = $item->tytulem;
            $array[$key]['kontrahent'] = $item->kontrahent;
        }
        return $array;
    }

}
