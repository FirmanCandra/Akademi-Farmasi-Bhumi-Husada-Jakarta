<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tendik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TendikController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'nama'                  => 'required',
            'email'                 => 'nullable|email',
            'kontak'                => 'nullable',
            'jabatan_fungsional'    => 'nullable',
            'pendidikan_tertinggi'  => 'nullable',
            'fokus_keilmuan'        => 'nullable',
            'foto'                  => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('foto')) {
            $data['foto'] = $r->file('foto')->store('pegawai/tendik', 'public');
        }

        Tendik::create($data);

        // <<— go back to the Struktur tab
        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Tendik ditambahkan.');
    }

    public function update(Request $r, Tendik $tendik)
    {
        $data = $r->validate([
            'nama'                  => 'required',
            'email'                 => 'nullable|email',
            'kontak'                => 'nullable',
            'jabatan_fungsional'    => 'nullable',
            'pendidikan_tertinggi'  => 'nullable',
            'fokus_keilmuan'        => 'nullable',
            'foto'                  => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('foto')) {
            if ($tendik->foto) {
                Storage::disk('public')->delete($tendik->foto);
            }
            $data['foto'] = $r->file('foto')->store('pegawai/tendik', 'public');
        }

        $tendik->update($data);

        // <<— stay on Struktur tab after save
        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Tendik diperbarui.');
    }

    public function destroy(Tendik $tendik)
    {
        if ($tendik->foto) {
            Storage::disk('public')->delete($tendik->foto);
        }

        $tendik->delete();

        // <<— stay on Struktur tab after delete
        return redirect()->to(route('admin.dashboard') . '#struktur')
            ->with('ok', 'Tendik dihapus.');
    }
}
