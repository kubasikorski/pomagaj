<?php

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\BackendUser::create([
            'username' => 'admin',
            'email'    => 'rdev@rdev.pl',
            'password' => bcrypt('passwd'),
            'is_admin' => true
        ]);
    }
}
