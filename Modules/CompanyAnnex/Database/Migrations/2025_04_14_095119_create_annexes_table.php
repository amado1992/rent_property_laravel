<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAnnexesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annexes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_created')->nullable();

            $table->decimal('client_rental_price', 15, 2)->default(0.00);
            $table->decimal('company_rental_price', 15, 2)->default(0.00);

            $table->decimal('client_furniture_rental_price', 15, 2)->default(0.00);
            $table->decimal('company_furniture_rental_price', 15, 2)->default(0.00);

            $table->foreignId('status_company_id')->nullable()->constrained('status_company')->nullOnDelete()->cascadeOnUpdate();

            $table->integer('furniture_companies_id')->unsigned()->nullable();
            $table->foreign('furniture_companies_id')->references('id')->on('providers')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->decimal('utility', 15, 2)->default(0.00);
            $table->text('payment_comments')->nullable();
            $table->boolean('signed_seal')->default(false);

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->decimal('client_internet_rental_price', 15, 2)->default(0.00);

            $table->integer('internet_companies_id')->unsigned()->nullable();
            $table->foreign('internet_companies_id')->references('id')->on('providers')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->string('person_contracting_internet')->nullable();
            $table->string('internet_service_account')->nullable();
            $table->text('internet_service_comments')->nullable();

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
        Schema::dropIfExists('annexes');
    }
}
