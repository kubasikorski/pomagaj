<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMmsUrlTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mms_url', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('domain_id')->unsigned()->nullable();
            $table->integer('locale_id')->unsigned()->nullable();
            $table->string('model');
            $table->integer('model_id');
            $table->string('url');
            $table->boolean('is_home')->nullable()->default(false);
            $table->timestamps();

            $table->index('domain_id');
            $table->foreign('domain_id')->references('id')->on('domains')->onDelete('cascade');
            
            $table->index('locale_id');
            $table->foreign('locale_id')->references('id')->on('locales')->onDelete('cascade');
            
            $table->index('url');
            $table->unique(['model', 'model_id']);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('mms_url');
    }
}
