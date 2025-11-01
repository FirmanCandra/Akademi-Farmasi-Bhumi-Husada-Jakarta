<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tendik extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'kontak',
        'foto',
        'jabatan_fungsional',
        'pendidikan_tertinggi',
        'fokus_keilmuan',
    ];

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute(): string
    {
        return $this->foto ? Storage::url($this->foto) : asset('assets/img/no-image.jpg');
    }
}
