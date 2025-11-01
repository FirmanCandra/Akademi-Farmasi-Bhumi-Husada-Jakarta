<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    use HasFactory;

    // Tambahkan baris ini:
    protected $table = 'berita';

    protected $fillable = ['judul', 'isi', 'gambar'];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : asset('assets/img/no-image.jpg');
    }
}
