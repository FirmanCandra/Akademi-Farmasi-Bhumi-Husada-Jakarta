<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpotlightProgram;

class SpotlightProgramSeeder extends Seeder
{
    public function run(): void
    {
        SpotlightProgram::truncate();

        SpotlightProgram::insert([
            [
                'title' => 'Pengabdian Masyarakat',
                'slug'  => 'pengabdian-masyarakat',
                'icon_class' => 'bi bi-people-fill',
                'excerpt' => 'Kegiatan pengabdian kepada masyarakat sebagai bentuk kontribusi nyata dalam peningkatan kesehatan dan edukasi.',
                'button_text' => 'Selengkapnya',
                'button_url'  => '#',
                'sort_order'  => 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Fasilitas',
                'slug'  => 'fasilitas',
                'icon_class' => 'bi bi-building-check',
                'excerpt' => 'Berbagai fasilitas modern untuk mendukung kegiatan akademik, laboratorium, serta kegiatan mahasiswa.',
                'button_text' => 'Selengkapnya',
                'button_url'  => '#',
                'sort_order'  => 2,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Sosialisasi Tracer Study',
                'slug'  => 'sosialisasi-tracer-study',
                'icon_class' => 'bi bi-search-heart',
                'excerpt' => 'Program tracer study untuk memantau dan menjalin komunikasi dengan alumni sebagai bahan evaluasi kampus.',
                'button_text' => 'Selengkapnya',
                'button_url'  => '#',
                'sort_order'  => 3,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
