<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\KidsCertificates;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsCertificatesController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function store(Request $request, $kidId)
    {
        $this->grant('crm-kids-create');
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'certificate_date' => 'required|date',
            'begin_date' => 'required|date',
            'end_date' => 'required|date',
        ]);
        /** @var Kids $model */
        $model = new KidsCertificates();
        $model->fill(array_merge($request->all(), [
            'kid_id' => $kidId
        ]))->save();
        alert('Wpis został utworzony!', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }


    public function destroy($kidId, $id)
    {
        KidsCertificates::findOrFail($id, ['id'])->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }
}
