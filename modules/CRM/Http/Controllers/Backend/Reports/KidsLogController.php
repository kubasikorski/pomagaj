<?php

namespace Modules\CRM\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use App\User;
use Modules\CRM\Entities\Kids;
use Spatie\Activitylog\Models\Activity;

class KidsLogController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request,$logid = null)
    {
        $this->grant('crm-reports-kids-log');
        $list = $this->getList();
        if($logid!=null){
            $details = $this->getDetails($logid);
        }else{
            $details = null;
        }
        return view('crm::backend.reports.kids-log.index', [
            'list' => $list,
            'details' => $details,
        ]);
    }

    private function getList()
    {
        return Activity::all();
    }
    private function getDetails($logid)
    {
        return Activity::all()->get($logid);
    }


}
