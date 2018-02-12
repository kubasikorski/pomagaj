<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use App\User;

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
        $dzieci = \DB::connection('import')->table('dzieci')->get();
        foreach ($dzieci as $item) {
            $Kids = Kids::firstOrNew(['id' => $item->idDzieci]);
            $Kids->id = $item->idDzieci;
            $Kids->name = $item->name;
            $Kids->surname = $item->surname;
            $Kids->address = strip_tags($item->address);
            $Kids->correspondence_address = strip_tags($item->address_post);
            $Kids->email = $item->email;
            $Kids->comment = strip_tags($item->uwagi);
            $Kids->phone = $item->phone;
            $Kids->save();
            // user
            $olduser = \DB::connection('import')->table('users')->where('idUsers', $item->idUsers)->first();
            $User = User::firstOrNew(['id' => $olduser->idUsers]);
            $User->id = $olduser->idUsers;
            $User->name = $item->name . ' ' . $item->surname;
            $User->login = $olduser->username;
            $User->email = $item->email;
            $User->kid_id = $Kids->id;
            $User->password = bcrypt($item->clear_pass);
            $User->save();
        }
        alert('Import został wykonany!', 'success');
        return redirect(route('backend.crm.kids.index'));
    }



}
