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
        Schema::table('status_pengaduan', function (Blueprint $table) {
            // Menambahkan kolom foto_bukti (nullable karena tidak semua status butuh foto, misal saat status 'diproses')
            $table->string('foto_bukti')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('status_pengaduan', function (Blueprint $table) {
            // Menghapus kolom jika di-rollback
            $table->dropColumn('foto_bukti');
        });
    }
};