<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LampiranPengaduan extends Model
{
    use HasFactory;

    protected $table = 'lampiran_pengaduan';

    protected $fillable = ['pengaduan_id', 'file_path'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }
}
