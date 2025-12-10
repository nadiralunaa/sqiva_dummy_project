<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            // FK ke rooms
            $table->unsignedBigInteger('room_id')
                  ->after('specialization_id');

            // audit user
            $table->unsignedBigInteger('created_by')
                  ->nullable()
                  ->after('room_id');

            $table->unsignedBigInteger('updated_by')
                  ->nullable()
                  ->after('created_by');

            // foreign key (opsional tapi bagus kalau ada)
            $table->foreign('room_id')
                  ->references('room_id')
                  ->on('rooms');

            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->foreign('updated_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            $table->dropColumn(['room_id', 'created_by', 'updated_by']);
        });
    }
};
