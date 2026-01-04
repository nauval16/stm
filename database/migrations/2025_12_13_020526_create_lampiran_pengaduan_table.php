<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran_pengaduan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengaduan_id')
                  ->constrained('pengaduan')
                  ->onDelete('cascade');

            $table->string('file_path');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran_pengaduan');
    }
};
