<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            //
            $table->unsignedInteger('kid_id')->nullable();
            $table->index('kid_id');
            $table->foreign('kid_id')->references('id')->on('kids')->onDelete('set null');
            //
            $table->unsignedInteger('import_id')->nullable();
            $table->index('import_id');
            $table->foreign('import_id')->references('id')->on('import_list')->onDelete('set null');
            //
            $table->date('data_operacji')->nullable();
            $table->string('dowod_ksiegowy')->nullable();
            $table->decimal('wplata',10,2)->nullable();
            $table->decimal('wyplata',10,2)->nullable();
            $table->string('tytulem')->nullable();
            $table->string('podopieczny')->nullable();
            $table->string('kontrahent')->nullable();
            $table->string('kategoria')->nullable();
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
        Schema::dropIfExists('transactions');
    }
}
