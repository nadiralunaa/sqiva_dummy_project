<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom untuk soft delete dan pencatat siapa yang membuat dan mengubah data
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes(); // Menambahkan kolom 'deleted_at' untuk soft delete
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom yang ditambahkan
            $table->dropColumn(['created_by', 'updated_by']);
            $table->dropSoftDeletes();
        });
    }
};
