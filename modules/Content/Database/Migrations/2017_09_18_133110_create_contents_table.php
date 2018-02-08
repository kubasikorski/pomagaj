<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('content_contents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('tree_id');
            $table->unsignedInteger('file_id')->nullable();
            $table->string('space');
            $table->string('type');
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('content')->nullable();
            $table->text('params')->nullable();
            $table->boolean('is_active')->default(false)->nullable();
            $table->integer('position');

            $table->timestamps();
            $table->softDeletes();

            $table->index('tree_id');
            $table->foreign('tree_id')->references('id')->on('content_tree')->onDelete('cascade');

            $table->index('file_id');
            $table->foreign('file_id')->references('id')->on('file_manager_files')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('content_contents');
    }
}
