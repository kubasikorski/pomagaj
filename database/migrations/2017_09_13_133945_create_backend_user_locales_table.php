<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBackendUserLocalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('backend_user_locales', function (Blueprint $table) {
            $table->unsignedInteger('user_id');
            $table->index('user_id');
            $table->foreign('user_id')->references('id')->on('backend_users')->onDelete('cascade');

            $table->unsignedInteger('domain_id');
            $table->index('domain_id');
            $table->foreign('domain_id')->references('id')->on('domains')->onDelete('cascade');

            $table->unsignedInteger('locale_id');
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
        Schema::dropIfExists('backend_user_locales');
    }
}
