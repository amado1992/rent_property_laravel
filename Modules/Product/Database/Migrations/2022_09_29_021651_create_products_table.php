<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->nullable();
            $table->text('description')->nullable();
            $table->decimal('purchase_price', 15, 2)->default(0.00);
            $table->integer('price_level')->default(0);
            $table->decimal('sale_price', 15, 2)->default(0.00);
            $table->decimal('weight', 15, 2)->default(0.00);
            $table->integer('amount')->default(1);
            $table->decimal('tax', 15, 2)->default(0.16);

            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('providers')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('catalogue_id')->unsigned()->nullable();
            $table->foreign('catalogue_id')->references('id')->on('catalogues')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('unit_measurement_id')->unsigned()->nullable();
            $table->foreign('unit_measurement_id')->references('id')->on('unit_measurements')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->text('url_image')->nullable();

            $table->foreignId('categorys_id')->nullable()->constrained('categorys')->onDelete('cascade')->onUpdate('cascade');

            $table->string('name')->nullable();
            $table->string('key')->nullable();

            $table->string('folder_name')->nullable();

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
        Schema::drop('products');
    }
}
