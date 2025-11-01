<?php

namespace App\Http\Controllers;

use App\Models\SpotlightProgram;
use App\Models\SpotlightItem;

class SpotlightPublicController extends Controller
{
    /**
     * Halaman program (mis. /program/fasilitas)
     * Menampilkan daftar item di dalam program tsb.
     */
    public function program(SpotlightProgram $program)
    {
        // pastikan eager load images agar efisien
        $items = $program->items()
            ->with(['images' => fn($q) => $q->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('programs.show', [
            'program' => $program,
            'items'   => $items,
        ]);
    }

    /**
     * Halaman detail item (mis. /program/fasilitas/laboratorium)
     * Menampilkan galeri gambar & deskripsi item.
     */
    public function item(SpotlightProgram $program, SpotlightItem $item)
    {
        // optional guard: item harus milik program ini
        abort_unless($item->program_id === $program->id, 404);

        $item->load(['images' => fn($q) => $q->orderBy('sort_order')]);

        return view('programs.item', [
            'program' => $program,
            'item'    => $item,
        ]);
    }
}
