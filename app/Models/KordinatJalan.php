<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KordinatJalan extends Model
{
    use HasFactory;

    protected $table = 'kordinat_jalan';

    protected $fillable = ['latitude', 'longitude'];

    public function jalan()
    {
        return $this->hasOne(Jalan::class, 'kordinat_id');
    }
}
