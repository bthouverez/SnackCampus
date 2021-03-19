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
                'name' => 'Bastien Thouverez',
                'email' => 'user@snackcampus.fr',
                'email_verified_at' => NULL,
                'password' => '$2y$10$Lu9cO1fBcDbIiK2yGyb.8e3yTTpnk5Jv/w7LrtD3Ygs.eJwuhU2mi',
                'is_admin' => '0',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2021-03-19 21:45:48',
                'updated_at' => '2021-03-19 21:45:48',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
            ),
            1 =>
            array (
                'id' => '2',
                'name' => 'admin',
                'email' => 'admin@snackcampus.fr',
                'email_verified_at' => NULL,
                'password' => '$2y$10$GI7gyTR7dN341tMP8tpea.PbngpIbClhveTFxKMGKlY8ZUw1Rwcim',
                'is_admin' => '1',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2021-03-19 22:27:26',
                'updated_at' => '2021-03-19 23:18:31',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
            ),
        ));


    }
}
