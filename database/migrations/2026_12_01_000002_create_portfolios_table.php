<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 190)->unique();
            $table->string('subtitle', 200)->nullable();
            $table->text('description');
            // "live" = sistem yang sudah berjalan, "study" = studi kasus.
            $table->string('type', 20)->default('study');
            $table->string('status', 30)->default('Konsep');
            $table->string('role', 100)->nullable();
            $table->string('project_url', 255)->nullable();
            // Path relatif di disk "public", misalnya portfolios/abc123.jpg.
            $table->string('image', 255)->nullable();
            $table->date('project_date');
            // Isi studi kasus yang panjang (masalah, solusi, fitur, peran pengguna, dan lain-lain).
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index('project_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
