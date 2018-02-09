<?php

namespace Modules\CRM\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\CRM\Entities\Kids;
use App\User;


class KidsSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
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

    }


}
