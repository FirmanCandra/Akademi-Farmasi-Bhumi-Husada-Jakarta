<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect(url('/admin#berita'))->with('ok', 'Berita ditambahkan.');
    }

    public function update(Request $r, Berita $beritum) // $beritum = binding resource
    {
        $data = $r->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('gambar')) {
            // hapus lama (opsional)
            if ($beritum->gambar) Storage::disk('public')->delete($beritum->gambar);
            $data['gambar'] = $r->file('gambar')->store('berita', 'public');
        }

        $beritum->update($data);

        return redirect(url('/admin#berita'))->with('ok', 'Berita diperbarui.');
    }

    public function destroy(Berita $beritum)
    {
        if ($beritum->gambar) Storage::disk('public')->delete($beritum->gambar);
        $beritum->delete();

        return redirect(url('/admin#berita'))->with('ok', 'Berita dihapus.');
    }
}
