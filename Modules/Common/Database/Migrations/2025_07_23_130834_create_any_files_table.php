<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAnyFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('any_files', function (Blueprint $table) {
            $table->id();
            $table->string('url')->nullable(); // url relative
            $table->string('name')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('folder_name')->nullable();
            $table->boolean('post_image')->default(false);

            $table->foreignId('contracts_id')->nullable()
                ->constrained('contracts')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->integer('products_id')->unsigned()->nullable();
            $table->foreign('products_id')->references('id')->on('products')->nullOnDelete('cascade')->onUpdate('cascade');

            $table->foreignId('properties_id')->nullable()
                ->constrained('properties')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('payments_id')->nullable()
                ->constrained('payments')
                ->nullOnDelete()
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
        Schema::dropIfExists('any_files');
    }
}
