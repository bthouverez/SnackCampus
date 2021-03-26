<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('users')->delete();

        \DB::table('users')->insert(array (
            0 =>
            array (
                'id' => '1',
                'name' => 'thouverez',
                'is_admin' => '1',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2021-03-19 21:45:48',
                'updated_at' => '2021-03-19 21:45:48',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
            ),
        ));


    }
}
