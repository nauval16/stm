<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 20)->unique()->after('name');
            $table->enum('jenis_kelamin', ['L', 'P'])->after('nik');
            $table->string('foto_profil')->nullable()->after('jenis_kelamin');
            $table->string('notelp', 15)->after('foto_profil');
            $table->enum('level', ['admin', 'user'])->default('user')->after('notelp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nama',
                'nik',
                'jenis_kelamin',
                'foto_profil',
                'notelp',
                'level'
            ]);
        });
    }
};
