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
            'fields' => $this->getFields(),
        ]);
    }

    public function makeExport(Request $request)
    {
        $fields = $request->get('field', []);
        $list = $this->getList($fields);
        \Excel::create('lista-dzieci', function ($excel) use ($list) {
            $excel->sheet('Lista dzieci', function ($sheet) use ($list) {
                $sheet->fromModel($list);
            });
        })->export('xls');
    }

    public function getList($fields)
    {
        if (count($fields) > 0) {
            return Kids::orderBy('surname', 'ASC')->get(array_merge(['id', 'surname', 'name'], $fields));
        } else {
            return Kids::orderBy('surname', 'ASC')->get();
        }
    }

    private function getFields()
    {
        $arr = [
            'accountant_number' => 'Numer księgowy',
            'birth_date' => 'Data urodzin',
            'join_date' => 'Data dołączenia',
        ];
        return $arr;
    }

}
