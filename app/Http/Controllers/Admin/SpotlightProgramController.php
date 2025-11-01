<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpotlightProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class SpotlightProgramController extends Controller
{
    /**
     * List & manage spotlight programs.
     */
    public function index()
    {
        return view('admin.spotlights.index', [
            'items' => SpotlightProgram::orderBy('sort_order')->get(),
        ]);
    }

    /**
     * Store new spotlight program.
     */
    public function store(Request $r)
    {
        $data = $r->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', Rule::unique('spotlight_programs', 'slug')],
            'icon_class'   => ['nullable', 'string', 'max:255'],
            'excerpt'      => ['nullable', 'string', 'max:300'],
            'content'      => ['nullable', 'string'],
            'button_text'  => ['nullable', 'string', 'max:100'],
            'button_url'   => ['nullable', 'string', 'max:255'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
            'is_active'    => ['sometimes', 'boolean'],
            // === gambar utama (opsional) ===
            'featured_image' => ['nullable', 'image', 'max:2048'], // <= 2MB
        ]);

        $data['is_active'] = $r->boolean('is_active');

        // Simpan file gambar bila di-upload
        if ($r->hasFile('featured_image')) {
            $data['featured_image'] = $r->file('featured_image')->store('spotlights', 'public');
        }

        SpotlightProgram::create($data);

        return back()->with('ok', 'Program sorotan ditambahkan.');
    }

    /**
     * Update spotlight program.
     */
    public function update(Request $r, SpotlightProgram $spotlight)
    {
        $data = $r->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', Rule::unique('spotlight_programs', 'slug')->ignore($spotlight->id)],
            'icon_class'   => ['nullable', 'string', 'max:255'],
            'excerpt'      => ['nullable', 'string', 'max:300'],
            'content'      => ['nullable', 'string'],
            'button_text'  => ['nullable', 'string', 'max:100'],
            'button_url'   => ['nullable', 'string', 'max:255'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
            'is_active'    => ['sometimes', 'boolean'],
            // === gambar utama (opsional) ===
            'featured_image' => ['nullable', 'image', 'max:2048'], // <= 2MB
            // opsi hapus gambar (checkbox di form, optional)
            'remove_image'   => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $r->boolean('is_active');

        // Hapus gambar lama jika user minta remove_image
        if ($r->boolean('remove_image') && $spotlight->featured_image) {
            if (Storage::disk('public')->exists($spotlight->featured_image)) {
                Storage::disk('public')->delete($spotlight->featured_image);
            }
            $spotlight->featured_image = null;
        }

        // Jika upload baru, hapus yang lama lalu simpan yang baru
        if ($r->hasFile('featured_image')) {
            if ($spotlight->featured_image && Storage::disk('public')->exists($spotlight->featured_image)) {
                Storage::disk('public')->delete($spotlight->featured_image);
            }
            $data['featured_image'] = $r->file('featured_image')->store('spotlights', 'public');
        }

        $spotlight->update($data);

        return back()->with('ok', 'Program sorotan diperbarui.');
    }

    /**
     * Delete spotlight program.
     */
    public function destroy(SpotlightProgram $spotlight)
    {
        // hapus file gambar dari storage juga (jika ada)
        if ($spotlight->featured_image && Storage::disk('public')->exists($spotlight->featured_image)) {
            Storage::disk('public')->delete($spotlight->featured_image);
        }

        $spotlight->delete();

        return back()->with('ok', 'Program sorotan dihapus.');
    }
}
