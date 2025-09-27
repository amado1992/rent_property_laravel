<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContractServicesProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_services_products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('products_id')->unsigned()->nullable();
            $table->foreign('products_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');

            $table->dateTime('date_created')->nullable();
            $table->decimal('price', 15, 2)->default(0.00);
            $table->bigInteger('amount')->default(0);
            $table->decimal('tax', 15, 2)->default(0.00);
            $table->decimal('total', 15, 2)->default(0.00);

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
        Schema::dropIfExists('contract_services_products');
    }
}
