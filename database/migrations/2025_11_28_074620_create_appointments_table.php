<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->bigIncrements('appointment_id');

            $table->date('appointment_date');   // tanggal janji
            $table->time('appointment_time');   // jam janji (10 menit / slot, logika di controller)

            $table->string('status')->default('booked');
            $table->integer('queue_number');
            // contoh nilai: booked, done, cancelled

            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();

            $table->text('diagnosis')->nullable();

            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('doctor_id');
            $table->unsignedBigInteger('schedule_id');
            $table->unsignedBigInteger('updated_by');
            $table->unsignedBigInteger('created_by');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('patient_id')
                ->references('patient_id')->on('patients');

            $table->foreign('doctor_id')
                ->references('doctor_id')->on('doctors');

            $table->foreign('schedule_id')
                ->references('schedule_id')->on('schedules');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
