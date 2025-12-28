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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('organization'); // Nama Organisasi
            $table->string('role');         // Jabatan (Ketua, Anggota, dll)
            $table->string('duration');     // Periode (Contoh: 2023 - 2024)
            $table->string('certificate')->nullable();
            $table->text('description');    // Deskripsi tugas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
