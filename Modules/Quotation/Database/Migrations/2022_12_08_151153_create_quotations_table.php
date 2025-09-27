<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->nullable();
            $table->date('creation_date');
            $table->date('expiration_date');
            $table->string('project')->nullable();
            $table->string('seller');
            $table->enum('status', [
                'BORRADOR',
                'ACEPTADA',
                'CANCELADA']
            )->default('BORRADOR');
            $table->decimal('total_amount_piece', 15, 2)->default(0);
            $table->decimal('total_amount_kilograms', 15, 2)->default(0);
            $table->decimal('discount_applied', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_applied', 15, 2)->default(0);
            $table->decimal('retention', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('observations')->nullable();

            $table->integer('branch_office_id')->unsigned();
            $table->foreign('branch_office_id')->references('id')->on('branch_offices')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('customer_id')->unsigned();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('customer_contact_id')->unsigned()->nullable();
            $table->foreign('customer_contact_id')->references('id')->on('customer_contacts')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::drop('quotations');
    }
}
