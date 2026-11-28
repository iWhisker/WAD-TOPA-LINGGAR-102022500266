<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    // Nama tabel (supaya tidak otomatis jadi "teknisis")
    protected $table = 'teknisi';

    // Kolom yang boleh diisi lewat form
    protected $fillable = [
        'nama',
        'nik',
        'email',
        'no_hp',
        'alamat',
        'keahlian',
        'foto',
    ];
}