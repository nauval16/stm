<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi mass assignment
     */
    protected $fillable = [
        'name',
        'nik',
        'jenis_kelamin',
        'foto_profil',
        'notelp',
        'level',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /* ================= RELASI ================= */

    // User (masyarakat) bisa membuat banyak pengaduan
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'user_id');
    }

    // User bisa memberikan banyak ulasan
    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'user_id');
    }

    /* ================= HELPER ROLE ================= */

    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isUser()
    {
        return $this->level === 'user';
    }
}
