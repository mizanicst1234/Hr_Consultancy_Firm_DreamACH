<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();

            // Education info
            $table->string('university')->nullable();
            $table->string('department')->nullable();
            $table->string('semester')->nullable();

            // Address
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->text('address')->nullable();

            // Status (profile active / inactive)
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
