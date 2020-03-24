<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\ElearningKids;
use Modules\CRM\Entities\Kids;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsElearningController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function updateKid(Request $request, $kidId)
    {
        $this->grant('crm-kids-create');
        $model = Kids::findOrFail($kidId);
        $model->elearning_grants()->detach();
        $model->elearning_grants()->attach($request->get('elearning_none'));
        alert('Wpis został utworzony!', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }

}
