<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('types_properties_id')->nullable()
                ->constrained('types_properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('status')->nullable();
            $table->string('address')->nullable();
            $table->string('maintenance_price')->nullable();
            $table->decimal('rental_price', 15, 2)->default(0.00);

            $table->integer('total_surface')->default(0);
            $table->integer('covered_surface')->default(0);
            $table->integer('parking')->default(0);
            $table->integer('bedroom')->default(0);
            $table->string('description_bedroom')->nullable();
            $table->integer('half_bathroom')->default(0);
            $table->integer('bathroom')->default(0);
            $table->integer('years_seniority')->default(0);
            $table->text('url_file')->nullable();

            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('deleted')->default(false);

            $table->string('street')->nullable();
            $table->string('interior_number')->nullable();
            $table->string('exterior_number')->nullable();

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

            $table->integer('terrace')->default(0);

            $table->string('property_number')->nullable();
            $table->text('number_parking_spaces')->nullable();
            $table->text('basement_assigned_parking')->nullable();
            $table->string('name_administration_contact')->nullable();
            $table->string('phone_administration_contact')->nullable();
            $table->string('email_administration_contact')->nullable();
            $table->string('name_lobby_contact')->nullable();
            $table->string('phone_lobby_contact')->nullable();

            $table->boolean('furnished')->default(false);

            $table->boolean('includes_internet')->default(false);

            $table->boolean('no_pets')->default(false);
            $table->boolean('elevators')->default(false);
            $table->boolean('integral_kitchen')->default(false);
            $table->boolean('security')->default(false);
            $table->boolean('playground_area')->default(false);
            $table->boolean('gym')->default(false);
            $table->boolean('party_room')->default(false);
            $table->boolean('multi_purpose_room')->default(false);
            $table->boolean('swimming_pool')->default(false);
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
        Schema::dropIfExists('properties');
    }
}
