<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dosen extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'kontak',
        'foto',
        'nidn',
        'jabatan_fungsional',
        'pendidikan_tertinggi',
        'status_ikatan_kerja',
        'fokus_keilmuan',
    ];

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute(): string
    {
        return $this->foto ? Storage::url($this->foto) : asset('assets/img/no-image.jpg');
    }
}
