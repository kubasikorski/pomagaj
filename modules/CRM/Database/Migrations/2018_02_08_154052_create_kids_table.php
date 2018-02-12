<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKidsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kids', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('surname')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('correspondence_address')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('join_date')->nullable();
            $table->string('legal_guardian_name')->nullable();
            $table->string('legal_guardian_phone')->nullable();
            $table->string('legal_guardian_name2')->nullable();
            $table->string('legal_guardian_phone2')->nullable();
            $table->string('accountant_number')->nullable();
            $table->text('diagnosis_of_the_disease')->nullable();
            $table->date('contract_expiration_date')->nullable();
            $table->string('photo_file')->nullable();
            $table->text('comment')->nullable();
            $table->boolean('is_active')->nullable()->default(false);
            $table->boolean('is_visible')->nullable()->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kids');
    }
}
