<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pdk extends Model
{
    use SoftDeletes;

   protected $table = 'pdks';

    protected $fillable = [
        'nik',
        'kk',
        'nama',
        'kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'alamat',
        'pekerjaan',
        'agama',
        'pendidikan',
        'SHDK',
        'status',
    ];
}
