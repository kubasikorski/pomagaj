<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Kalnoy\Nestedset\NestedSet;

class CreateContentTreeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('content_tree', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('domain_id')->nullable();
            $table->index('domain_id');
            $table->foreign('domain_id')->references('id')->on('domains')->onDelete('set null');
            $table->unsignedInteger('locale_id')->nullable();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->string('template')->nullable();
            $table->string('redirect')->nullable();
            $table->boolean('is_active')->nullable()->default(false);
            $table->boolean('is_visible')->nullable()->default(false);
            $table->boolean('is_submenu_visible')->nullable()->default(false);
            $table->boolean('is_home')->nullable()->default(false);
            NestedSet::columns($table);
            $table->timestamps();
            $table->softDeletes();



            $table->index('locale_id');
            $table->foreign('locale_id')->references('id')->on('locales')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('content_tree');
    }
}
