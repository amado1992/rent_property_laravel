<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            $table->integer('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('branch_offices_id')->unsigned()->nullable();
            $table->foreign('branch_offices_id')->references('id')->on('branch_offices')->onDelete('cascade')->onUpdate('cascade');

            $table->dateTime('date_created')->nullable();
            $table->text('folio')->nullable();

            $table->integer('quantity');
            $table->integer('sold');
            $table->integer('given');
            $table->decimal('revenues', 15, 2)->default(0);
            $table->decimal('sales_price', 15, 2)->default(0);
            $table->decimal('purchase_price', 15, 2)->default(0);

            $table->integer('user_created_id')->unsigned()->nullable();
            $table->foreign('user_created_id')->references('id')->on('users')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('user_updated_id')->unsigned()->nullable();
            $table->foreign('user_updated_id')->references('id')->on('users')->nullOnDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('inventories');
    }
}
