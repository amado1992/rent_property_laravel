<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description', 600);
            $table->string('text_long')->nullable();
            $table->decimal('amount_piece', 15, 2)->default(0);
            $table->decimal('amount_kilograms', 15, 2)->default(0);
            $table->integer('percent')->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->integer('discount')->default(0);
            $table->decimal('discount_applied', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->integer('vat')->default(0);
            $table->decimal('vat_applied', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('observations')->nullable();

            $table->integer('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('quotation_id')->unsigned();
            $table->foreign('quotation_id')->references('id')->on('quotations')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::drop('quotation_products');
    }
}
