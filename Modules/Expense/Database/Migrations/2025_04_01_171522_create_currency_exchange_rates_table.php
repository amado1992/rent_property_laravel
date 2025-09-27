<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCurrencyExchangeRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('currency_exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('base_currency'); // Moneda base (ej: MXN)
            $table->string('target_currency'); // Moneda destino (ej: USD)
            $table->decimal('rate', 18, 8); // Tasa con 6 decimales (ej: 0.850000)
            $table->date('date')->index(); // Fecha de la tasa (para histórico)
            $table->timestamps();

            // Índices para búsquedas rápidas
            $table->unique(['base_currency', 'target_currency', 'date'], 'idx_unique_rates');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currency_exchange_rates');
    }
}
