<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDomainLocalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('domain_locales', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('domain_id');
            $table->unsignedInteger('locale_id');
            $table->boolean('is_active')->default(false)->nullable();
            $table->boolean('is_visible')->default(false)->nullable();

            $table->index('domain_id');
            $table->foreign('domain_id')->references('id')->on('domains')->onDelete('cascade');

            $table->index('locale_id');
            $table->foreign('locale_id')->references('id')->on('locales')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('domain_locales');
    }
}
