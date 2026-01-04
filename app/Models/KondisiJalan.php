<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KondisiJalan extends Model
{
    use HasFactory;

    protected $table = 'kondisi_jalan';

    protected $fillable = ['kondisi', 'deskripsi'];

    public function jalan()
    {
        return $this->hasMany(Jalan::class, 'kondisi_id');
    }
}
