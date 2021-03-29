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
                'time' => '12:00:00',
                'user_id' => '1',
                'lunch_id' => '2',
                'entree_id' => '8',
                'yoghurt_id' => '11',
                'dessert_id' => '16',
                'drink_id' => '24',
                'created_at' => '2021-03-27 21:37:50',
                'updated_at' => '2021-03-27 21:37:50',
            ),
            1 =>
            array (
                'id' => '2',
                'date' => date('Y-m-d'),
                'time' => '12:20:00',
                'user_id' => '2',
                'lunch_id' => '4',
                'entree_id' => '10',
                'yoghurt_id' => '12',
                'dessert_id' => '16',
                'drink_id' => '27',
                'created_at' => '2021-03-27 21:37:50',
                'updated_at' => '2021-03-27 21:37:50',
            ),
            2 =>
            array (
                'id' => '3',
                'date' => date('Y-m-d', strtotime("-1 days")),
                'time' => '12:20:00',
                'user_id' => '2',
                'lunch_id' => '5',
                'entree_id' => '9',
                'yoghurt_id' => '13',
                'dessert_id' => '15',
                'drink_id' => '28',
                'created_at' => '2021-03-27 21:37:51',
                'updated_at' => '2021-03-27 21:37:51',
            ),
        ));


    }
}
