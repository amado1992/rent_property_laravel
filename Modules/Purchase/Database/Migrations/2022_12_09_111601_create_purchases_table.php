<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->nullable();
            $table->date('date');
            $table->enum('ticket_type', [
                'COMPRA', 'INSUMOS SERVICIOS', 'OTROS'
            ])->default('COMPRA');
            $table->enum('currency', ['PESOS_MXN', 'DOLARES'])->default('PESOS_MXN');
            $table->enum('payment_way', ['CONTADO', 'CRÉDITO'])->default('CONTADO');
            $table->date('payment_date')->nullable();
            $table->decimal('discount_applied', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_applied', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->enum('payment_status', [
                'NO_PAGADA',
                'PAGADA',
                'CANCELADA'
            ])->default('NO_PAGADA');
            $table->enum('status', [
                'EN_COMPRA', 'EN_RECEPCION', 'RECIBIDA', 'RECIBIDA_PARCIAL', 'CANCELADA'
            ])->default('EN_COMPRA');
            $table->text('observations')->nullable();

            $table->integer('branch_office_id')->unsigned();
            $table->foreign('branch_office_id')->references('id')->on('branch_offices')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('quotation_id')->unsigned()->nullable();
            $table->foreign('quotation_id')->references('id')->on('quotations')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('payment_format_id')->unsigned()->nullable();
            $table->foreign('payment_format_id')->references('id')->on('payment_formats')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('providers')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('user_employee_id')->unsigned();
            $table->foreign('user_employee_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('user_authorize_id')->unsigned();
            $table->foreign('user_authorize_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('bill_id')->unsigned()->nullable();
            $table->foreign('bill_id')->references('id')->on('bills')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::drop('purchases');
    }
}
