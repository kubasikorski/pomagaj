<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKidsCertificatesOfDisabilityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kids_certificates_of_disability', function (Blueprint $table) {
            $table->increments('id');
            $table->date('certificate_date')->nullable();
            $table->string('certificate_name')->nullable();
            $table->text('certificate_description')->nullable();
            $table->date('begin_date')->nullable();
            $table->date('end_date')->nullable();

            $table->unsignedInteger('kid_id')->nullable();
            $table->index('kid_id');
            $table->foreign('kid_id')->references('id')->on('kids')->onDelete('cascade');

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
        Schema::dropIfExists('kids_certificates_of_disability');
    }
}
