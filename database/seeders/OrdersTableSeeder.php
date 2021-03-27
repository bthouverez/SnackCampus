<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OrdersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('orders')->delete();

        \DB::table('orders')->insert(array (
            // One order for today for each user, one more order for yesterday for user 2
            0 =>
            array (
                'id' => '1',
                'date' => date('Y-m-d'),
                'delivery' => '12:00:00',
                'user_id' => '1',
                'lunch_id' => '2',
                'entree_id' => '5',
                'yoghurt_id' => '9',
                'dessert_id' => '12',
                'drink_id' => '19',
                'created_at' => '2021-03-27 21:37:50',
                'updated_at' => '2021-03-27 21:37:50',
            ),
            1 =>
            array (
                'id' => '2',
                'date' => date('Y-m-d'),
                'delivery' => '12:20:00',
                'user_id' => '2',
                'lunch_id' => '4',
                'entree_id' => '7',
                'yoghurt_id' => '8',
                'dessert_id' => '13',
                'drink_id' => '25',
                'created_at' => '2021-03-27 21:37:50',
                'updated_at' => '2021-03-27 21:37:50',
            ),
            2 =>
            array (
                'id' => '3',
                'date' => date('Y-m-d', strtotime("-1 days")),
                'delivery' => '12:20:00',
                'user_id' => '2',
                'lunch_id' => '1',
                'entree_id' => '7',
                'yoghurt_id' => '8',
                'dessert_id' => '13',
                'drink_id' => '5',
                'created_at' => '2021-03-27 21:37:51',
                'updated_at' => '2021-03-27 21:37:51',
            ),
        ));


    }
}
