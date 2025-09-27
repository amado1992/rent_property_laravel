<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProprietaryPropertyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proprietary_property', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proprietors_id')->nullable()
                ->constrained('proprietors')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('properties_id')->nullable()
                ->constrained('properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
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
        Schema::dropIfExists('proprietary_property');
    }
}
