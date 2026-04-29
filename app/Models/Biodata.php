<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    protected $fillable = [
        'user_id', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'kewarganegaraan',
        'pendidikan_formal', 'kontak_darurat', 'prestasi', 'sosial_media', 'foto_profil', 'foto_background'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'pendidikan_formal' => 'array',
        'kontak_darurat' => 'array',
        'prestasi' => 'array',
        'sosial_media' => 'array',
    ];
}
