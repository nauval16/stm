<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalan', function (Blueprint $table) {
            $table->id();

            // Relasi kondisi jalan
            $table->foreignId('kondisi_id')
                  ->constrained('kondisi_jalan')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Data utama jalan
            $table->string('nama_jalan', 150);
            $table->string('kecamatan', 100);

            // Koordinat langsung di tabel jalan
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalan');
    }
};
