<?php

namespace Modules\CRM\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\CRM\Entities\Kids;
use App\User;

class ImportKids extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'crm:import:kids';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import kids.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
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

    /**
     * Get the console command arguments.
     *
     * @return array
     */

}
