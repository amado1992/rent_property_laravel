<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoiceServiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_service', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoices_id')->nullable()
                ->constrained('invoices')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('products_id')->unsigned()->nullable();
            $table->foreign('products_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');


            $table->dateTime('date_created')->nullable();
            $table->integer('quantity')->default(0);
            $table->bigInteger('total_quantity')->default(0);

            $table->decimal('revenues', 15, 2)->default(0.00);
            $table->decimal('total_revenues', 15, 2)->default(0.00);
            $table->decimal('sales_price', 15, 2)->default(0.00);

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
        Schema::dropIfExists('invoice_service');
    }
}
