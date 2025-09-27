<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProprietorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proprietors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('identity_document')->nullable();
            $table->text('address')->nullable();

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
            $table->foreign('fiscal_regimen_id')->references('id')->on('fiscal_regimens')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('use_cfdi_id')->unsigned()->nullable();
            $table->foreign('use_cfdi_id')->references('id')->on('use_cfdis')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('payment_method_id')->unsigned()->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('payment_format_id')->unsigned()->nullable();
            $table->foreign('payment_format_id')->references('id')->on('payment_formats')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('cologne_id')->unsigned()->nullable();
            $table->foreign('cologne_id')->references('id')->on('colognes')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('location_id')->unsigned()->nullable();
            $table->foreign('location_id')->references('id')->on('locations')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('municipality_id')->unsigned()->nullable();
            $table->foreign('municipality_id')->references('id')->on('municipalities')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('state_country_id')->unsigned()->nullable();
            $table->foreign('state_country_id')->references('id')->on('states_countries')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('country_id')->unsigned()->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('postal_code_id')->unsigned()->nullable();
            $table->foreign('postal_code_id')->references('id')->on('postal_codes')->nullOnDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('proprietors');
    }
}
