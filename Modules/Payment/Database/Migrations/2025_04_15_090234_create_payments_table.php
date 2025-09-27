<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->text('folio')->nullable();
            $table->dateTime('date_created')->nullable();
            $table->integer('payment_term')->default(0);
            $table->text('observation')->nullable();
            $table->text('url_file')->nullable();

            $table->dateTime('expiration_start_date')->nullable();
            $table->dateTime('expiration_end_date')->nullable();
            $table->decimal('amount_money', 15, 2)->default(0.00);

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('annexes_id')->nullable()
                ->constrained('annexes')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->integer('branch_offices_id')->unsigned()->nullable();
            $table->foreign('branch_offices_id')->references('id')->on('branch_offices')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('payment_formats_id')->unsigned()->nullable();
            $table->foreign('payment_formats_id')->references('id')->on('payment_formats')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->dateTime('paid_date')->nullable();
            $table->string('payment_invoice_number')->nullable();
            $table->decimal('amount_money_target_currency', 65, 2)->default(0.00);

            $table->foreignId('currency_exchange_rates_id')->nullable()
                ->constrained('currency_exchange_rates')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('projection_date')->nullable();
            $table->decimal('projection_amount_money', 15, 2)->default(0.00);
            $table->decimal('projection_amount_money_target_currency', 15, 2)->default(0.00);

            $table->foreignId('mode_id')->nullable()
                ->constrained('mode')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('expenses_id')->nullable()
                ->constrained('expenses')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('folder_name')->nullable();
            $table->boolean('was_projection')->default(false);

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
        Schema::dropIfExists('payments');
    }
}
