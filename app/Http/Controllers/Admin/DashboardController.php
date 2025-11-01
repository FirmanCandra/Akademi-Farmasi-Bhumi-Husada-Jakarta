<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\ContactMessage;
use App\Models\Dosen;
use App\Models\Tendik;
use App\Models\SpotlightProgram;
use App\Models\HeaderSlide;

class DashboardController extends Controller
{
    public function index()
    {
        // helper: ambil jumlah item sebuah program sorotan via slug ATAU title
        $spCount = function (string $key): int {
            $prog = SpotlightProgram::where('slug', $key)
                ->orWhere('title', $key)
                ->first();

            return $prog ? $prog->items()->count() : 0;
        };

        return view('admin.dashboard', [
            // data list untuk tiap tab
            'beritas'      => Berita::latest()->get(),
            'messages'     => ContactMessage::latest()->get(),
            'dosens'       => Dosen::orderBy('nama')->get(),
            'tendiks'      => Tendik::orderBy('nama')->get(),
            'spotlights'   => SpotlightProgram::with(['items.images'])
                ->orderBy('sort_order')
                ->get(),
            'headerSlides' => HeaderSlide::orderBy('sort_order')->get(),

            // statistik ringkas (tambah yang kamu minta)
            'stats' => [
                'berita_total'    => Berita::count(),
                'pesan_total'     => ContactMessage::count(),
                'pesan_unread'    => ContactMessage::where('is_read', false)->count(),

                'dosen_total'     => Dosen::count(),
                'tendik_total'    => Tendik::count(),

                // Program Sorotan per kategori (pakai slug ATAU title)
                'spot_pengabdian' => $spCount('pengabdian-masyarakat') ?: $spCount('Pengabdian Masyarakat'),
                'spot_fasilitas'  => $spCount('fasilitas') ?: $spCount('Fasilitas'),
                'spot_sosialisasi' => $spCount('sosialisasi-tracer-study') ?: $spCount('Sosialisasi Tracer Study'),

                'header_total'    => HeaderSlide::count(),
            ],
        ]);
    }
}
