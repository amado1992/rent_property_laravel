<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMovementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->string('number')->nullable();
            $table->date('date');
            $table->decimal('amount', 15, 2);
            $table->decimal('balance', 15, 2);
            $table->string('observation');

            $table->foreignId('inventory_id')->nullable()
                ->constrained('inventories')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('invoice_id')->nullable()
                ->constrained('invoices')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('motive_movement_id')->unsigned()->nullable();
            $table->foreign('motive_movement_id')->references('id')->on('motive_movements')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('purchase_id')->unsigned()->nullable();
            $table->foreign('purchase_id')->references('id')->on('purchases')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('movements');
    }
}
