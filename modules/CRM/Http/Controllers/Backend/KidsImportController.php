<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;


/**
 * Class KidsPhotoController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsImportController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function import()
    {
        \Artisan::call("crm:import:kids");
        alert('Import został wykonany!', 'success');
        return redirect(route('backend.crm.kids.index'));
    }



}
