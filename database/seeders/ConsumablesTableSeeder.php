<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ConsumablesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('consumables')->delete();

        \DB::table('consumables')->insert(array (
            // 1 - Lunches
            // 4 lunches for today (seed everyday when testing)
            0 =>
            array (
                'id' => '1',
                'label' => 'chicken tomato panini',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d'),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:40',
                'updated_at' => '2021-03-27 21:49:40',
            ),
            1 =>
            array (
                'id' => '2',
                'label' => 'grilled chicken wrap',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d'),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:40',
                'updated_at' => '2021-03-27 21:49:40',
            ),
            2 =>
            array (
                'id' => '3',
                'label' => 'tomate mozza basilic panini',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d'),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:41',
                'updated_at' => '2021-03-27 21:49:41',
            ),
            3 =>
            array (
                'id' => '4',
                'label' => 'sandwich rosette',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d'),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:41',
                'updated_at' => '2021-03-27 21:49:41',
            ),
            // 3 lunches for yesterday
            4 =>
            array (
                'id' => '5',
                'label' => 'pizza kebab',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d', strtotime("-1 days")),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:41',
                'updated_at' => '2021-03-27 21:49:41',
            ),
            5 =>
            array (
                'id' => '6',
                'label' => 'mexican wrap',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d', strtotime("-1 days")),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:42',
                'updated_at' => '2021-03-27 21:49:42',
            ),
            6 =>
            array (
                'id' => '7',
                'label' => 'complete salad',
                'price' => '4.0',
                'stock' => 10,
                'date' => date('Y-m-d', strtotime("-1 days")),
                'type_id' => '1',
                'created_at' => '2021-03-27 21:49:42',
                'updated_at' => '2021-03-27 21:49:42',
            ),
            // 2 - Entrees
            7 =>
            array (
                'id' => '8',
                'label' => 'entree 1',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '2',
                'created_at' => '2021-03-27 21:49:42',
                'updated_at' => '2021-03-27 21:49:42',
            ),
            8 =>
            array (
                'id' => '9',
                'label' => 'entree 2',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '2',
                'created_at' => '2021-03-27 21:49:42',
                'updated_at' => '2021-03-27 21:49:42',
            ),
            9 =>
            array (
                'id' => '10',
                'label' => 'entree 3',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '2',
                'created_at' => '2021-03-27 21:49:43',
                'updated_at' => '2021-03-27 21:49:43',
            ),
            // 3 - Yoghurts
            10 =>
            array (
                'id' => '11',
                'label' => 'lemon yoghurt',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '3',
                'created_at' => '2021-03-27 21:49:43',
                'updated_at' => '2021-03-27 21:49:43',
            ),
            11 =>
            array (
                'id' => '12',
                'label' => 'strawberry yoghurt',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '3',
                'created_at' => '2021-03-27 21:49:43',
                'updated_at' => '2021-03-27 21:49:43',
            ),
            12 =>
            array (
                'id' => '13',
                'label' => 'other yoghurt',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '3',
                'created_at' => '2021-03-27 21:49:43',
                'updated_at' => '2021-03-27 21:49:43',
            ),
            // 4 - Desserts
            13 =>
            array (
                'id' => '14',
                'label' => 'apple',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '4',
                'created_at' => '2021-03-27 21:49:44',
                'updated_at' => '2021-03-27 21:49:44',
            ),
            14 =>
            array (
                'id' => '15',
                'label' => 'cake',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '4',
                'created_at' => '2021-03-27 21:49:44',
                'updated_at' => '2021-03-27 21:49:44',
            ),
            15 =>
            array (
                'id' => '16',
                'label' => 'ice cream',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '4',
                'created_at' => '2021-03-27 21:49:44',
                'updated_at' => '2021-03-27 21:49:44',
            ),
            // 5 - Drinks
            16 =>
            array (
                'id' => '17',
                'label' => 'latte',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:45',
                'updated_at' => '2021-03-27 21:49:45',
            ),
            17 =>
            array (
                'id' => '18',
                'label' => 'cappucino',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:45',
                'updated_at' => '2021-03-27 21:49:45',
            ),
            18 =>
            array (
                'id' => '19',
                'label' => 'macchiato',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:46',
                'updated_at' => '2021-03-27 21:49:46',
            ),
            19 =>
            array (
                'id' => '20',
                'label' => 'hot chocolate',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:46',
                'updated_at' => '2021-03-27 21:49:46',
            ),
            20 =>
            array (
                'id' => '21',
                'label' => 'espresso',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:46',
                'updated_at' => '2021-03-27 21:49:46',
            ),
            21 =>
            array (
                'id' => '22',
                'label' => 'long coffee',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:47',
                'updated_at' => '2021-03-27 21:49:47',
            ),
            22 =>
            array (
                'id' => '23',
                'label' => 'coffee with milk',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:47',
                'updated_at' => '2021-03-27 21:49:47',
            ),
            23 =>
            array (
                'id' => '24',
                'label' => 'tea',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:47',
                'updated_at' => '2021-03-27 21:49:47',
            ),
            24 =>
            array (
                'id' => '25',
                'label' => 'freshly pressed orange juice',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:48',
                'updated_at' => '2021-03-27 21:49:48',
            ),
            25 =>
            array (
                'id' => '26',
                'label' => 'perrier',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:48',
                'updated_at' => '2021-03-27 21:49:48',
            ),
            26 =>
            array (
                'id' => '27',
                'label' => 'coca',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:48',
                'updated_at' => '2021-03-27 21:49:48',
            ),
            27 =>
            array (
                'id' => '28',
                'label' => 'ice tea',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:48',
                'updated_at' => '2021-03-27 21:49:48',
            ),
            28 =>
            array (
                'id' => '29',
                'label' => 'bottle of water',
                'price' => '1.5',
                'stock' => 10,
                'date' => NULL,
                'type_id' => '5',
                'created_at' => '2021-03-27 21:49:49',
                'updated_at' => '2021-03-27 21:49:49',
            ),
        ));


    }
}
