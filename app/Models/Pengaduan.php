<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
   protected $fillable = [
    'user_id',
    'nama',
    'alamat',
    'jenis_kelamin',
    'perusahaan',
    'no_hp',
    'isi_pengaduan',
    'status',
    'bukti'
];
}
