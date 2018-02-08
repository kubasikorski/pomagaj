<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddParentIdToBackendGrantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('backend_grants', function (Blueprint $table) {
            $table->unsignedInteger('parent_id')->after('id')->nullable();
            $table->index('parent_id');
            $table->foreign('parent_id')->references('id')->on('backend_grants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('backend_grants', function (Blueprint $table) {
            $table->dropForeign('backend_grants_parent_id_foreign');
            $table->dropIndex('backend_grants_parent_id_index');
            $table->dropColumn('parent_id');
        });
    }
}
