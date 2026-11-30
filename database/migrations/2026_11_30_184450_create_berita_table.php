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
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('title');
        $table->string('slug')->unique();
        $table->string('thumb')->nullable();

        // Relasi ke tabel users
        $table->foreignId('author')
              ->constrained('users')
              ->cascadeOnDelete();

        // Relasi ke tabel kategori
        $table->foreignId('category')
              ->constrained('kategori')
              ->cascadeOnDelete();

        $table->string('desc')->nullable();
        $table->longText('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
