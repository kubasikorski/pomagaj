<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateImportListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_list', function (Blueprint $table) {
            $table->increments('id');
            $table->string('orig_file_name')->nullable();
            $table->string('storage_file_name')->nullable();
            $table->string('import_hash')->nullable();
            $table->dateTime('import_date')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->index('user_id');
            $table->foreign('user_id')->references('id')->on('backend_users')->onDelete('set null');
            $table->boolean('is_processed')->nullable()->default(false);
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
        Schema::dropIfExists('import_list');
    }
}
