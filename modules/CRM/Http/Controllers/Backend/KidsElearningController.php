<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\ElearningKids;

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
        ElearningKids::where('kid_id', $kidId)->delete();
        $nodes = $request->get('elearning_none');
        if ($nodes && count($nodes) > 0) {
            foreach ($nodes as $node => $value) {
                $elnode = new ElearningKids();
                $elnode->kid_id = $kidId;
                $elnode->content_tree_id = $node;
                $elnode->save();
            }
        }
        alert('Wpis został utworzony!', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }

}
