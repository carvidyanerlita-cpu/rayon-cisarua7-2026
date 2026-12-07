<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanction_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Menyapu Koridor & Buang Sampah
            $table->integer('duration_days')->default(7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanction_tasks');
    }
};