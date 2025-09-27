<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentang_desa', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->default('Tentang Desa');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable(); // untuk logo/foto desa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentang_desa');
    }
};