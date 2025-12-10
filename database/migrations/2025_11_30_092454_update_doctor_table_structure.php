<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id('consultation_id');
            $table->text('diagnosis')->nullable();
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('appointment_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('appointment_id')
                ->references('appointment_id') // ✅ PERBAIKAN
                ->on('appointments')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {

            // Rollback: tambah kolom lama kembali
            $table->string('nama')->nullable();
            $table->string('email')->nullable();
            $table->string('jenis_kelamin')->nullable();
        });
    }
};
