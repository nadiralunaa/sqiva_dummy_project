<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id('patient_id');

            $table->string('nik', 20)->unique();
            $table->string('name', 150);
            $table->string('email')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->date('dob'); // date of birth

            // opsional: kalau mau
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
