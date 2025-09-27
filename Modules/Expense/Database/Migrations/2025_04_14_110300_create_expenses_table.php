<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->text('folio')->nullable();
            $table->dateTime('date_created')->nullable();
            $table->decimal('amount_money', 15, 2)->default(0.00);
            $table->decimal('amount_money_target_currency', 15, 2)->default(0.00);

            $table->integer('products_id')->unsigned()->nullable();
            $table->foreign('products_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('operation_type_id')->nullable()
                ->constrained('operation_type')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->integer('providers_id')->unsigned()->nullable();
            $table->foreign('providers_id')->references('id')->on('providers')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->integer('branch_offices_id')->unsigned()->nullable();
            $table->foreign('branch_offices_id')->references('id')->on('branch_offices')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->text('observation')->nullable();

            $table->decimal('iva_base_currency', 15, 2)->default(0.00);
            $table->decimal('iva_target_currency', 15, 2)->default(0.00);
            $table->decimal('total_base_currency', 15, 2)->default(0.00);
            $table->decimal('total_target_currency', 15, 2)->default(0.00);
            $table->decimal('fee_base_currency', 15, 2)->default(0.00);
            $table->decimal('fee_target_currency', 15, 2)->default(0.00);
            $table->decimal('percent', 5, 2)->default(0); // 99.99% or 100.00%

            $table->foreignId('currency_exchange_rates_id')->nullable()
                ->constrained('currency_exchange_rates')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->decimal('price_with_vat', 15, 2)->default(0.00);
            $table->decimal('price_with_vat_and_fee', 15, 2)->default(0.00);
            $table->boolean('isProjection')->default(false);

            $table->foreignId('annexes_id')->nullable()
                ->constrained('annexes')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->decimal('fee_onetime', 15, 2)->default(0.00);
            $table->decimal('total_initial_onetime_expense', 15, 2)->default(0.00);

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
        Schema::dropIfExists('expenses');
    }
}
