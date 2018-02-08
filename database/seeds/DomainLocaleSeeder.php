<?php

use Illuminate\Database\Seeder;

class DomainLocaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('domains')->insert(
            [
                'id'        => 1,
                'name'      => 'MMS',
                'domain'    => 'rdev.pl',
                'is_active' => 1
            ]
        );

        DB::table('locales')->insert([
            [
                'id'        => 1,
                'name'      => 'Polski',
                'code'      => 'pl',
                'is_active' => 1
            ],
            [
                'id'        => 2,
                'name'      => 'English',
                'code'      => 'en',
                'is_active' => 1
            ]
        ]);

        DB::table('domain_locales')->insert([
            [
                'domain_id'  => 1,
                'locale_id'  => 1,
                'is_active'  => 1,
                'is_visible' => 1,
            ],
            [
                'domain_id'  => 1,
                'locale_id'  => 2,
                'is_active'  => 1,
                'is_visible' => 1,
            ]
        ]);
    }
}
