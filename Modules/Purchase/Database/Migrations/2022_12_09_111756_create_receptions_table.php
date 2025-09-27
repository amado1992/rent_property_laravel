<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receptions', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date');
            $table->string('document_number')->nullable();
            $table->enum('delivery_method', ['SUCURSAL', 'ENTREGA_EXPRESS'])->default('SUCURSAL');
            $table->enum('status', [
                'EN_RECEPCION', 'RECEPCIONADA', 'RECEPCIONADA_PARCIAL'
            ])->default('EN_RECEPCION');
            $table->decimal('discount_applied', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_applied', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('observations')->nullable();

            $table->integer('purchase_id')->unsigned();
            $table->foreign('purchase_id')->references('id')->on('purchases')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('user_authorize_id')->unsigned();
            $table->foreign('user_authorize_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::drop('receptions');
    }
}
