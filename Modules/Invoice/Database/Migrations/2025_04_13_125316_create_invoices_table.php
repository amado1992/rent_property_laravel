<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->text('folio')->nullable();
            $table->dateTime('date_created')->nullable();
            $table->integer('payment_term')->default(0);
            $table->text('observation')->nullable();

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('payment_formats_id')->unsigned()->nullable();
            $table->foreign('payment_formats_id')->references('id')->on('payment_formats')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('branch_offices_id')->unsigned()->nullable();
            $table->foreign('branch_offices_id')->references('id')->on('branch_offices')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('invoices');
    }
}
