<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('berita')->insert([
            [
                'judul' => 'Berita Pertama',
                'isi' => 'Ini adalah isi berita pertama.',
                'gambar' => 'https://via.placeholder.com/300x200.png?text=Berita+1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Berita Kedua',
                'isi' => 'Ini adalah isi berita kedua.',
                'gambar' => 'https://via.placeholder.com/300x200.png?text=Berita+2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Berita Ketiga',
                'isi' => 'Ini adalah isi berita ketiga.',
                'gambar' => 'https://via.placeholder.com/300x200.png?text=Berita+3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Berita Keempat',
                'isi' => 'Ini adalah isi berita keempat.',
                'gambar' => 'https://via.placeholder.com/300x200.png?text=Berita+4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
