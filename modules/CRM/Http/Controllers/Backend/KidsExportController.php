<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;

/**
 * Class KidsExportController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsExportController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function index()
    {
        $this->grant('crm-kids-export');
        return view('crm::backend.kids.export', [

        ]);
    }

    public function makeExport()
    {
        $list = $this->getList();
        \Excel::create('lista-dzieci', function ($excel) use ($list) {
            $excel->sheet('Lista dzieci', function ($sheet) use ($list) {
                $sheet->fromModel($list);
            });
        })->export('xls');
    }

    public function getList()
    {
        return Kids::orderBy('surname', 'ASC')->get();
    }

}
