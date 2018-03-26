<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNewsListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news_list', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('group_id')->nullable();
            $table->string('title');
            $table->date('date');
            $table->string('read_more_url')->nullable();
            $table->text('content')->nullable();
            $table->text('params')->nullable();
            $table->unsignedInteger('file_id')->nullable();
            $table->boolean('is_active')->default(false)->nullable();
            $table->integer('fbid')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('group_id');
            $table->foreign('group_id')->references('id')->on('news_groups')->onDelete('set null');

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
        Schema::dropIfExists('news_list');
    }
}
