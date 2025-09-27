<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfigurationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('configurations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('trade_name');
            $table->string('reason_social');
            $table->string('rfc');
            $table->string('email')->unique();
            $table->string('cellphone');
            $table->string('website');
            $table->string('street');
            $table->string('exterior_number');
            $table->string('interior_number')->nullable();

            $table->integer('fiscal_regimen_id')->unsigned();
            $table->foreign('fiscal_regimen_id')->references('id')->on('fiscal_regimens');

            $table->integer('cologne_id')->unsigned();
            $table->foreign('cologne_id')->references('id')->on('colognes');

            $table->integer('location_id')->unsigned()->nullable();
            $table->foreign('location_id')->references('id')->on('locations');

            $table->integer('municipality_id')->unsigned();
            $table->foreign('municipality_id')->references('id')->on('municipalities');

            $table->integer('state_country_id')->unsigned();
            $table->foreign('state_country_id')->references('id')->on('states_countries');

            $table->integer('country_id')->unsigned();
            $table->foreign('country_id')->references('id')->on('countries');

            $table->integer('postal_code_id')->unsigned();
            $table->foreign('postal_code_id')->references('id')->on('postal_codes');

            $table->decimal('iva_country', 65, 2)->default(0.00);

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
        Schema::drop('configurations');
    }
}
