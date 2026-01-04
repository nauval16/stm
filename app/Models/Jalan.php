<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jalan extends Model
{
    use HasFactory;

    protected $table = 'jalan';

    protected $fillable = [
        'kondisi_id',
        'latitude',
        'longitude',
        'nama_jalan',
        'kecamatan'
    ];

    public function kondisi()
    {
        return $this->belongsTo(KondisiJalan::class, 'kondisi_id');
    }

    public function cctv()
    {
        return $this->hasMany(Cctv::class, 'jalan_id');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'jalan_id');
    }
}
