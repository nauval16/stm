<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cctv', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jalan_id')
                  ->constrained('jalan')
                  ->onDelete('cascade');

            $table->string('gambar')->nullable();
            $table->string('link_akses');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cctv');
    }
};
