<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Tambahkan kolom role_id (nullable dulu supaya tidak error)
            $table->unsignedBigInteger('role_id')->nullable()->after('id');
        });


        Schema::table('users', function (Blueprint $table) {
            // 3. Hapus kolom role lama
            $table->dropColumn('role');

            // 4. Jadikan role_id wajib dan tambahkan foreign key
            $table->unsignedBigInteger('role_id')->nullable(false)->change();

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Rollback: tambah role string kembali
            $table->string('role')->nullable()->after('id');

            // Hapus role_id
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        // Tidak bisa restore data role lama secara otomatis
    }
};
