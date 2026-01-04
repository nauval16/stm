<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cctv extends Model
{
    use HasFactory;

    protected $table = 'cctv';

    protected $fillable = ['jalan_id', 'gambar', 'link_akses'];

    public function jalan()
    {
        return $this->belongsTo(Jalan::class, 'jalan_id');
    }
}
