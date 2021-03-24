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
                    'distinguished_name' => '$2y$10$zNRSck0goUDph4PJAInHeeyjGgAQLIT0DmF2ywEazxlVfIc426jCu',
                    'remember_token' => NULL,
                    'created_at' => '2021-03-19 21:45:48',
                    'updated_at' => '2021-03-19 21:45:48',
                ),
            1 =>
                array (
                    'id' => '2',
                    'name' => 'csnd0000',
                    'is_admin' => '0',
                    'distinguished_name' => '$2y$10$eTVVk/zezLPV2ou9BMYpbuOZaiuyacBG9cHoOpf9fivEhqy9xirym',
                    'remember_token' => NULL,
                    'created_at' => '2021-03-24 20:46:02',
                    'updated_at' => '2021-03-24 20:46:02',
                ),
        ));


    }
}
