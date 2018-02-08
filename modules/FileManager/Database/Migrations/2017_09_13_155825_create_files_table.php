<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_manager_files', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('dir_id')->nullable();
            $table->string('hash')->nullable();
            $table->string('file_name')->nullable();
            $table->string('original_name')->nullable();
            $table->string('title')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('extension')->nullable();
            $table->integer('size')->nullable();
            $table->boolean('is_image')->default(false);
            $table->integer('image_width')->nullable();
            $table->integer('image_height')->nullable();
            $table->timestamps();

            $table->index('dir_id');
            $table->foreign('dir_id')->references('id')->on('file_manager_dirs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file_manager_files');
    }
}
