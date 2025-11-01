<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function show($id)
    {
        $berita = Berita::findOrFail($id);

        // Ambil 4 berita lain, exclude berita saat ini
        $berita_lain = Berita::where('id', '!=', $id)
            ->latest()
            ->take(4)
            ->get();

        return view('berita.show', compact('berita', 'berita_lain'));
    }

    public function index()
    {
        // Tampilkan semua berita dengan pagination
        $beritas = Berita::latest()->paginate(12); // atur 12 per halaman sesuai selera
        return view('berita.index', compact('beritas'));
    }
}
