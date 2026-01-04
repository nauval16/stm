<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_pengaduan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengaduan_id')
                  ->constrained('pengaduan')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->string('status', 50);
            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_pengaduan');
    }
};
