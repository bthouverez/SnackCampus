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
                    'is_admin' => '1',
                    'hash_objectguid' => '$6$$zFflCF0Vu6S9MVy7tE9MrKdHHCJvDUQ8QatJ4PmoZHFRjJVHWPnjaCMqSf20NF7jJ.xwN69y8XXiTFZhZGfWa0',
                    'remember_token' => NULL,
                    'created_at' => '2021-03-19 21:45:48',
                    'updated_at' => '2021-03-19 21:45:48',
                ),
            1 =>
                array (
                    'id' => '2',
                    'is_admin' => '0',
                    'hash_objectguid' => '$6$',
                    'remember_token' => NULL,
                    'created_at' => '2021-03-19 21:45:48',
                    'updated_at' => '2021-03-19 21:45:48',
                ),
                2 =>
                array (
                    'id' => '3',
                    'is_admin' => '0',
                    'hash_objectguid' => '$6$6f854ze',
                    'remember_token' => NULL,
                    'created_at' => '2021-03-19 21:45:48',
                    'updated_at' => '2021-03-19 21:45:48',
                ),
        ));


    }
}
