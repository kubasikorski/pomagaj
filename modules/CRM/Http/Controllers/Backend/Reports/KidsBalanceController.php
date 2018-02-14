<?php

namespace Modules\CRM\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\Transactions;

class KidsBalanceController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->grant('crm-reports-kidsbalance');
        $filter = session('crm.kidsbalance.filter', []);
        $kids = Kids::orderBy('surname', 'ASC')->get(['id', 'name', 'surname']);
        if (count($filter) > 0) {
            $list = $this->getList($filter);
        } else {
            $list = null;
        }

        return view('crm::backend.reports.kidsbalance.index', [
            'list' => $list,
            'kids' => $kids,
            'filter' => $filter,
        ]);
    }

    private function getList($filter){
        $list = Kids::where(function ($query) use ($filter) {
            if (isset($filter['kid_id'])) {
                $query->where('id', $filter['kid_id']);
            }
        })->get(['id','name','surname']);
        foreach ($list as $kid) {
            $calcBalance = $this->calcBalance($kid->id, (isset($filter['data_operacji_od']) ? $filter['data_operacji_od'] : null), (isset($filter['data_operacji_do']) ? $filter['data_operacji_do'] : null));
            $kid->nbalance = number_format($calcBalance->sum, 2, '.', '');
            $kid->in = number_format($calcBalance->in, 2, '.', '');
            $kid->out = number_format($calcBalance->out, 2, '.', '');
        }
        return $list;
    }

    private function calcBalance($kidId, $dateFrom, $dateTo)
    {
        $result = new \stdClass();
        $result->sum = 0;
        $result->in = 0;
        $result->out = 0;
        $feed = Transactions::where(function ($query) use ($kidId, $dateFrom, $dateTo) {
            $query->where('kid_id', $kidId);
            if (isset($dateFrom) && $dateFrom != '') {
                $query->whereDate('data_operacji', '>=', $dateFrom);
            }
            if (isset($dateTo) && $dateTo != '') {
                $query->whereDate('data_operacji', '<=', $dateTo);
            }
        })->get(['wplata', 'wyplata']);
        foreach ($feed as $item) {
            if ($item->wplata > 0) {
                $result->in += $item->wplata;
                $result->sum += $item->wplata;
            }
            if ($item->wyplata > 0) {
                $result->out += $item->wyplata;
                $result->sum -= $item->wyplata;
            }
            $result->in = round($result->in, 2);
            $result->out = round($result->out, 2);
            $result->sum = round($result->sum, 2);
        }
        return $result;
    }


    public function filterSet(Request $request)
    {
        $filter = [];
        foreach ($request->get('filter', []) as $k => $v) {
            if ($v) {
                $filter[$k] = $v;
            }
        }
        session()->put('crm.kidsbalance.filter', $filter);
        return redirect(route('backend.crm.reports.kids-balance.index'));
    }

    public function filterReset()
    {
        session()->forget('crm.kidsbalance.filter');
        return redirect(route('backend.crm.reports.kids-balance.index'));
    }

    public function xlsExport(Request $request){
        $filter = session('crm.kidsbalance.filter', []);
        $array = $this->getList($filter);
        \Excel::create('raport-salda-dzieci', function($excel) use($array) {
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
