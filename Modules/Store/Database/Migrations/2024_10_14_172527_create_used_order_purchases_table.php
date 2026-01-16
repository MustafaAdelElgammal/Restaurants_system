<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsedOrderPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('used_order_purchases', function (Blueprint $table) {
            $table->id();
            $table->integer('quantity');
            $table->integer('used_qty');
            $table->integer('remain');
            $table->unsignedBigInteger('st_trans_head_id');
            $table->unsignedBigInteger('receive_item_id');
            $table->unsignedBigInteger('st_trans_head_detail_id');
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
        Schema::dropIfExists('used_order_purchases');
    }
}
