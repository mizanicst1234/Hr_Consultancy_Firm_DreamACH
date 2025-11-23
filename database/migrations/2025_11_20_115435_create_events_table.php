<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->dateTime('event_datetime')->nullable();
            $table->string('location')->nullable();

            $table->boolean('is_paid')->default(false);
            $table->decimal('fee', 10, 2)->nullable();

            $table->string('registration_link')->nullable();

            $table->enum('status', ['upcoming', 'completed', 'cancelled'])->default('upcoming');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
