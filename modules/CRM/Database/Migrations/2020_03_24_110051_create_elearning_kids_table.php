<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateElearningKidsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('elearning_kids', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('kid_id')->nullable();
            $table->index('kid_id');
            $table->foreign('kid_id')->references('id')->on('kids')->onDelete('cascade');

            $table->unsignedInteger('content_tree_id')->nullable();
            $table->index('content_tree_id');
            $table->foreign('content_tree_id')->references('id')->on('content_tree')->onDelete('cascade');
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
        Schema::dropIfExists('elearning_kids');
    }
}
