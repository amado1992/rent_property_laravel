<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reason_social')->nullable();
            $table->string('rfc')->nullable();
            $table->string('email')->nullable();
            $table->string('cellphone')->nullable();
            $table->string('phone')->nullable();
            $table->string('street')->nullable();
            $table->string('interior_number')->nullable();
            $table->string('exterior_number')->nullable();
            $table->integer('payment_term')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('sex')->nullable();

            $table->integer('fiscal_regimen_id')->unsigned()->nullable();
            $table->foreign('fiscal_regimen_id')->references('id')->on('fiscal_regimens')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('use_cfdi_id')->unsigned()->nullable();
            $table->foreign('use_cfdi_id')->references('id')->on('use_cfdis')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('payment_method_id')->unsigned()->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('payment_format_id')->unsigned()->nullable();
            $table->foreign('payment_format_id')->references('id')->on('payment_formats')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('cologne_id')->unsigned()->nullable();
            $table->foreign('cologne_id')->references('id')->on('colognes')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('location_id')->unsigned()->nullable();
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('municipality_id')->unsigned()->nullable();
            $table->foreign('municipality_id')->references('id')->on('municipalities')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('state_country_id')->unsigned()->nullable();
            $table->foreign('state_country_id')->references('id')->on('states_countries')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('country_id')->unsigned()->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade')->onUpdate('cascade');;

            $table->integer('postal_code_id')->unsigned()->nullable();
            $table->foreign('postal_code_id')->references('id')->on('postal_codes')->onDelete('cascade')->onUpdate('cascade');;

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
        Schema::drop('customers');
    }
}
