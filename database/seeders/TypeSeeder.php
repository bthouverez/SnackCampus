<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('types')->delete();

        \DB::table('types')->insert(array (
            0 =>
                array (
                    'id' => '1',
                    'label' => 'lunch',
                    'created_at' => '2021-03-27 01:18:48',
                    'updated_at' => '2021-03-27 01:18:48',
                ),
            1 =>
                array (
                    'id' => '2',
                    'label' => 'entree',
                    'created_at' => '2021-03-27 01:18:48',
                    'updated_at' => '2021-03-27 01:18:48',
                ),
            2 =>
                array (
                    'id' => '3',
                    'label' => 'yoghurt',
                    'created_at' => '2021-03-27 01:18:48',
                    'updated_at' => '2021-03-27 01:18:48',
                ),
            3 =>
                array (
                    'id' => '4',
                    'label' => 'dessert',
                    'created_at' => '2021-03-27 01:18:48',
                    'updated_at' => '2021-03-27 01:18:48',
                ),
            4 =>
                array (
                    'id' => '5',
                    'label' => 'drink',
                    'created_at' => '2021-03-27 01:18:48',
                    'updated_at' => '2021-03-27 01:18:48',
                ),
        ));
    }
}
