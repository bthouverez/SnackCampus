<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('delivery');
            $table->foreignId('user_id')->constrained();
            $table->foreignId('lunch_id')->constrained('consumables');
            $table->foreignId('entree_id')->constrained('consumables');
            $table->foreignId('yoghurt_id')->constrained('consumables');
            $table->foreignId('dessert_id')->constrained('consumables');
            $table->foreignId('drink_id')->constrained('consumables');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
