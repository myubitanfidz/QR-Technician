<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); // Untuk keamanan QR
            $table->string('name');
            $table->foreignId('category_id')->constrained();
            $table->foreignId('location_id')->constrained();
            $table->json('technical_data')->nullable(); // Untuk menyimpan spek apa saja (JSON)
            $table->enum('status', ['normal', 'broken', 'repairing'])->default('normal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
