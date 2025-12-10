<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {

            $table->bigIncrements('schedule_id');

            // relasi ke dokter
            $table->unsignedBigInteger('doctor_id');

            // tanggal berlaku jadwal
            $table->date('start_date'); // tanggal mulai jadwal berlaku
            $table->date('end_date');   // tanggal berakhir jadwal berlaku

            // jam praktik per hari
            $table->time('start_time'); // contoh: 08:00
            $table->time('end_time');   // contoh: 10:00

            $table->timestamps();
            $table->softDeletes();

            // foreign key
            $table->foreign('doctor_id')
                ->references('doctor_id')
                ->on('doctors')
                ->onDelete('cascade');

            // index untuk mempercepat query jadwal berdasarkan dokter
            $table->index('doctor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
