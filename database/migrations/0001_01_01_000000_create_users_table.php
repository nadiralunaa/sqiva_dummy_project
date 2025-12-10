<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('user_id'); // PK sesuai ERD

            $table->string('username', 100)->unique();
            $table->string('password'); // hash
            $table->enum('role', ['admin', 'receptionist', 'doctor', 'cashier']);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // optional FK ke users sendiri
            // $table->foreign('created_by')->references('user_id')->on('users')->nullOnDelete();
            // $table->foreign('updated_by')->references('user_id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
