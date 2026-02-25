<?php
// database/migrations/xxxx_xx_xx_create_kerjasama_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerjasama', function (Blueprint $table) {
            $table->id('id_kerjasama');
            $table->string('lembaga_mitra', 150);
            $table->boolean('tingkat_internasional')->default(0);
            $table->boolean('tingkat_nasional')->default(0);
            $table->boolean('tingkat_lokal')->default(0);
            $table->text('judul_kegiatan');
            $table->text('manfaat')->nullable();
            $table->string('waktu_durasi', 100)->nullable();
            $table->string('bukti_kerjasama', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerjasama');
    }
};