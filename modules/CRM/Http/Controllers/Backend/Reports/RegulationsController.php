<?php

namespace Modules\CRM\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;

class RegulationsController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->grant('crm-reports-kidsbalance');
        $list = $this->getList();
        return view('crm::backend.reports.regulations-acceptance.index', [
            'list' => $list,
        ]);
    }

    private function getList()
    {
        return Kids::get();
    }



}
