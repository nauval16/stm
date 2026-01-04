<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'jalan_id',
        'judul',
        'deskripsi',
        'lokasi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jalan()
    {
        return $this->belongsTo(Jalan::class, 'jalan_id');
    }

    public function lampiran()
    {
        return $this->hasMany(LampiranPengaduan::class, 'pengaduan_id');
    }

    public function status()
    {
        return $this->hasMany(StatusPengaduan::class, 'pengaduan_id');
    }

    public function statusTerakhir()
{
    return $this->hasOne(StatusPengaduan::class, 'pengaduan_id')
                ->latestOfMany();
}
}
