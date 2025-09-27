<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProvidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reason_social');
            $table->string('rfc');
            $table->string('email')->nullable()->unique();
            $table->string('cellphone')->nullable();
            $table->string('phone')->nullable();
            $table->string('street')->nullable();
            $table->string('interior_number')->nullable();
            $table->string('exterior_number')->nullable();
            $table->integer('payment_term')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();

            $table->integer('fiscal_regimen_id')->unsigned();
            $table->foreign('fiscal_regimen_id')->references('id')->on('fiscal_regimens');

            $table->integer('use_cfdi_id')->unsigned();
            $table->foreign('use_cfdi_id')->references('id')->on('use_cfdis');

            $table->integer('payment_method_id')->unsigned()->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods');

            $table->integer('payment_format_id')->unsigned()->nullable();
            $table->foreign('payment_format_id')->references('id')->on('payment_formats');

            $table->integer('cologne_id')->unsigned();
            $table->foreign('cologne_id')->references('id')->on('colognes');

            $table->integer('location_id')->unsigned()->nullable();
            $table->foreign('location_id')->references('id')->on('locations');

            $table->integer('municipality_id')->unsigned();
            $table->foreign('municipality_id')->references('id')->on('municipalities');

            $table->integer('state_country_id')->unsigned()->nullable();
            $table->foreign('state_country_id')->references('id')->on('states_countries');

            $table->integer('country_id')->unsigned()->nullable();
            $table->foreign('country_id')->references('id')->on('countries');

            $table->integer('postal_code_id')->unsigned();
            $table->foreign('postal_code_id')->references('id')->on('postal_codes');

            $table->unique(array('reason_social', 'rfc'));

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('providers');
    }
}
