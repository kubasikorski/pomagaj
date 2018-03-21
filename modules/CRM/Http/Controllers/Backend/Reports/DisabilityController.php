<?php

namespace Modules\CRM\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\KidsCertificates;

class DisabilityController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->grant('crm-reports-disability');
        $filter = session('crm.disability.filter', []);
        $kids = Kids::orderBy('surname', 'ASC')->get(['id', 'name', 'surname']);
        if (count($filter) > 0) {
            $list = $this->getList($filter);
        } else {
            $list = null;
        }

        return view('crm::backend.reports.disability.index', [
            'list' => $list,
            'kids' => $kids,
            'filter' => $filter,
        ]);
    }

    private function getList($filter)
    {
        $list = KidsCertificates::orderBy('certificate_date', 'ASC')->where(function ($query) use ($filter) {
            if (isset($filter['kid_id'])) {
                $query->where('kid_id', $filter['kid_id']);
            }
            if (isset($filter['data_konca_od'])) {
                $query->whereDate('end_date','>=', $filter['data_konca_od']);
            }
            if (isset($filter['data_konca_do'])) {
                $query->whereDate('end_date','<=', $filter['data_konca_do']);
            }
        })->get();
        foreach($list as $item){
            $item->name = $item->kid->name;
            $item->surname = $item->kid->surname;
        }
        return $list;
    }


    public function filterSet(Request $request)
    {
        $filter = [];
        foreach ($request->get('filter', []) as $k => $v) {
            if ($v) {
                $filter[$k] = $v;
            }
        }
        session()->put('crm.disability.filter', $filter);
        return redirect(route('backend.crm.reports.disability.index'));
    }

    public function filterReset()
    {
        session()->forget('crm.disability.filter');
        return redirect(route('backend.crm.reports.disability.index'));
    }

    public function xlsExport(Request $request)
    {
        $filter = session('crm.disability.filter', []);
        $array = $this->getList($filter);
        \Excel::create('raport-orzeczen', function ($excel) use ($array) {
            $excel->sheet('Arkusz1', function ($sheet) use ($array) {
                $sheet->fromArray($array);
            });
        })->export('xls');
    }


}
