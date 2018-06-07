<?php

namespace Modules\CRM\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use App\User;
use Modules\CRM\Entities\KidsCertificates;

class RODOController extends Controller
{


    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->grant('crm-reports-kidsbalance');
        $list = $this->getList();
        return view('crm::backend.reports.rodo-acceptance.index', [
            'list' => $list,
        ]);
    }

    private function getList()
    {
        return User::orderBy('login', 'ASC')->whereNotNull('rodo_accept_date')->get(['id', 'name', 'login', 'email', 'rodo_accept_date']);
    }


    public function xlsExport(Request $request)
    {
        $array = $this->getList();
        \Excel::create('akceptacje-rodo', function ($excel) use ($array) {
            $excel->sheet('Arkusz1', function ($sheet) use ($array) {
                $sheet->fromArray($array);
            });
        })->export('xls');
    }


}
