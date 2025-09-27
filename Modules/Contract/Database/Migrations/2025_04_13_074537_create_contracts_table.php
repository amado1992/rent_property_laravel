<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->text('folio')->nullable();
            $table->dateTime('date_created')->nullable();
            $table->dateTime('lease_start_date')->nullable();
            $table->dateTime('lease_end_date')->nullable();
            $table->string('status')->nullable();
            $table->decimal('rental_price', 15, 2)->default(0.00);
            $table->decimal('internet', 15, 2)->default(0.00);
            $table->decimal('iva', 15, 2)->default(0.00);

            $table->decimal('legal_policy', 15, 2)->default(0.00);
            $table->decimal('fee', 15, 2)->default(0.00);
            $table->decimal('fee_onetime', 15, 2)->default(0.00);
            $table->integer('percent')->default(0);
            $table->decimal('total_initial_onetime_expense', 15, 2)->default(0.00);

            $table->decimal('guarantee_deposit', 15, 2)->default(0.00);
            $table->decimal('guarantee_deposit_proprietary', 15, 2)->default(0.00);
            $table->decimal('guarantee_deposit_fee', 15, 2)->default(0.00);
            $table->decimal('guarantee_deposit_proprietary_fee', 15, 2)->default(0.00);
            $table->decimal('total_guarantee_deposit', 15, 2)->default(0.00);
            $table->decimal('total_guarantee_deposit_proprietary', 15, 2)->default(0.00);
            $table->integer('guarantee_deposit_percent')->default(0);

            $table->boolean('include_first_payment_receipt')->default(false);

            $table->decimal('total_services_products', 15, 2)->default(0.00);
            $table->decimal('total_monthly_expense', 15, 2)->default(0.00);
            $table->decimal('subtotal_monthly_expense_without_tax', 15, 2)->default(0.00);
            $table->decimal('total_tax', 15, 2)->default(0.00);
            $table->decimal('total_final_expense', 15, 2)->default(0.00);

            $table->integer('payment_term')->default(0);
            $table->text('url_file')->nullable();
            $table->boolean('deleted')->default(false);

            $table->integer('customers_id')->unsigned()->nullable();
            $table->foreign('customers_id')->references('id')->on('customers')->onDelete('cascade')->onUpdate('cascade');

            $table->foreignId('properties_id')->nullable()
                ->constrained('properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('types_leases_id')->nullable()
                ->constrained('types_leases')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('payment_formats_id')->unsigned()->nullable();
            $table->foreign('payment_formats_id')->references('id')->on('payment_formats')->onDelete('cascade')->onUpdate('cascade');

            // Vat included: do not show VAT in the template
            $table->decimal('rental_price_vat_included', 15, 2)->default(0.00);
            $table->decimal('guarantee_deposit_vat_included', 15, 2)->default(0.00);
            $table->decimal('guarantee_deposit_proprietary_vat_included',15, 2)->default(0.00);
            $table->decimal('legal_policy_vat_included', 15, 2)->default(0.00);
            // end vat included

            $table->string('template')->nullable(); // do not show or show VAT in the template
            $table->text('note')->nullable();

            $table->boolean('will_renew')->default(false);
            $table->boolean('use_custom_folio')->default(false); // In edit contract
            $table->string('custom_folio')->nullable(); // In edit contract
            $table->decimal('surplus', 15, 2)->default(0.00); // sobra

            $table->foreignId('companies_id')->nullable()->constrained('companies')->nullOnDelete()->cascadeOnUpdate();
            $table->string('contract_no')->nullable();
            $table->string('company_no')->nullable();

            $table->decimal('payment_lease_agreement_month_one', 15, 2)->default(0.00);
            $table->decimal('payment_lease_agreement_each_month', 15, 2)->default(0.00);
            $table->text('payment_comments')->nullable();

            $table->boolean('signed_with_owner')->default(false);
            $table->string('mi_x')->nullable();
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
        Schema::dropIfExists('contracts');
    }
}
