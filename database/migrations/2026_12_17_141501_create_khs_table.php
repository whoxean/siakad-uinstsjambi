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
    Schema::create('khs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->onDelete('cascade');
    $table->string('tahun_akademik')->default('2026/2027 Ganjil');
    $table->integer('nilai_angka')->default(0);
    $table->string('nilai_huruf', 2)->default('E');
    $table->decimal('bobot', 3, 2)->default(0.00);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khs');
    }
};
