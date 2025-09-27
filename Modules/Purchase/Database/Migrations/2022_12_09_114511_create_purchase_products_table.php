<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description', 600);
            $table->decimal('amount_piece', 15, 2)->default(0);
            $table->decimal('amount_kilograms', 15, 2)->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->integer('discount')->default(0);
            $table->decimal('discount_applied', 15, 2)->default(0);
            $table->integer('vat')->default(16);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_applied', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('observations')->nullable();

            $table->decimal('amount_piece_received', 15, 2)->default(0);
            $table->decimal('amount_kilograms_received', 15, 2)->default(0);
            $table->decimal('discount_applied_received', 15, 2)->default(0);
            $table->decimal('subtotal_received', 15, 2)->default(0);
            $table->decimal('vat_applied_received', 15, 2)->default(0);
            $table->decimal('total_received', 15, 2)->default(0);
            $table->text('observations_received')->nullable();

            $table->integer('product_id')->unsigned()->nullable();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('providers')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('purchase_id')->unsigned()->nullable();
            $table->foreign('purchase_id')->references('id')->on('purchases')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('reception_id')->unsigned()->nullable()->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('reception_id')->references('id')->on('receptions')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::drop('purchase_products');
    }
}
