<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Minggu 1 - Oktober 2026
            $table->integer('amount'); // Nominal wajib kas
            $table->date('due_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_periods');
    }
};