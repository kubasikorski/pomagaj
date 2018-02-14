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
        $balance = 0;
        if (count($filter) > 0) {
            $list = Transactions::where(
                function ($query) use ($filter) {
                    $this->filterQuery($query, $filter);
                }
            )->orderBy('data_operacji', 'desc')->get();
        } else {
            $list = null;
        }

        return view('crm::backend.reports.kidsbalance.index', [
            'list' => $list,
            'filter' => $filter,
        ]);
    }

    public function filterQuery(&$query, $filter)
    {
        if (isset($filter['data_operacji_od'])) {
            $query->whereDate('data_operacji', '>=', $filter['data_operacji_od']);
        }
        if (isset($filter['data_operacji_do'])) {
            $query->whereDate('data_operacji', '<=', $filter['data_operacji_do']);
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
        session()->put('crm.kidsbalance.filter', $filter);
        return redirect(route('backend.crm.reports.kidsbalance.index'));
    }

    public function filterReset()
    {
        session()->forget('crm.kidsbalance.filter');
        return redirect(route('backend.crm.reports.kidsbalance.index'));
    }

}
