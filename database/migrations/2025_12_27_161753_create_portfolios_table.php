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
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');       // Judul Projek
            $table->string('client')->nullable(); // Nama Klien (jika ada)
            $table->text('description');   // Deskripsi Projek
            $table->string('image');       // Screenshot Projek
            $table->string('link')->nullable();
            $table->date('date_project')->nullable(); // Tanggal pengerjaan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
