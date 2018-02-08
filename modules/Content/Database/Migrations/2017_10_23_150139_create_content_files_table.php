<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContentFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('content_files', function (Blueprint $table) {
            $table->unsignedInteger('content_id');
            $table->unsignedInteger('file_id');
            $table->integer('position');
            $table->string('title')->nullable();
            $table->string('link_title')->nullable();
            $table->string('link_url')->nullable();

            $table->index('content_id');
            $table->foreign('content_id')->references('id')->on('content_contents')->onDelete('cascade');

            $table->index('file_id');
            $table->foreign('file_id')->references('id')->on('file_manager_files')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('content_files');
    }
}
