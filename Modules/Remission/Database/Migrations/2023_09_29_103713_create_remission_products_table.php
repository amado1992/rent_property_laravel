<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemissionProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('remission_products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description', 600);
            $table->decimal('amount_piece', 15, 2)->default(0);
            $table->decimal('amount_kilograms', 15, 2)->default(0);
            $table->text('observations')->nullable();

            $table->integer('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('products');

            $table->integer('remission_id')->unsigned();
            $table->foreign('remission_id')->references('id')->on('remissions');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('remission_products');
    }
}
