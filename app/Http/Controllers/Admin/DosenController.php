<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DosenController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'kontak' => 'nullable',
            'nidn' => 'nullable',
            'jabatan_fungsional' => 'nullable',
            'pendidikan_tertinggi' => 'nullable',
            'status_ikatan_kerja' => 'nullable',
            'fokus_keilmuan' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($r->hasFile('foto')) {
            $data['foto'] = $r->file('foto')->store('pegawai/dosen', 'public');
        }
        Dosen::create($data);

        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Dosen ditambahkan.');
    }

    public function update(Request $r, Dosen $dosen)
    {
        $data = $r->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'kontak' => 'nullable',
            'nidn' => 'nullable',
            'jabatan_fungsional' => 'nullable',
            'pendidikan_tertinggi' => 'nullable',
            'status_ikatan_kerja' => 'nullable',
            'fokus_keilmuan' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($r->hasFile('foto')) {
            if ($dosen->foto) Storage::disk('public')->delete($dosen->foto);
            $data['foto'] = $r->file('foto')->store('pegawai/dosen', 'public');
        }
        $dosen->update($data);

        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Dosen diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->foto) Storage::disk('public')->delete($dosen->foto);
        $dosen->delete();

        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Dosen dihapus.');
    }
}
