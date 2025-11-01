<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpotlightProgram;
use App\Models\SpotlightItem;
use App\Models\SpotlightImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SpotlightItemController extends Controller
{
    public function index(SpotlightProgram $program)
    {
        $items = $program->items()->with('images')
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.spotlight-items.index', [
            'program' => $program,
            'items'   => $items,
        ]);
    }

    public function store(Request $r, SpotlightProgram $program)
    {
        $data = $r->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', Rule::unique('spotlight_items', 'slug')],
            'description' => ['nullable', 'string', 'max:600'],   // ← here
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'images.*'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if (blank($data['slug'] ?? null)) {
            $data['slug'] = Str::slug($data['title']);
        }

        $data['spotlight_program_id'] = $program->id;

        $item = SpotlightItem::create($data);

        if ($r->hasFile('images')) {
            $this->storeImages($r->file('images'), $item);
        }

        return redirect()
            ->route('admin.spotlights.items.index', $program)
            ->with('ok', 'Item berhasil dibuat.');
    }

    public function update(Request $r, SpotlightProgram $program, SpotlightItem $item)
    {
        abort_unless($item->spotlight_program_id === $program->id, 404);

        $onlyImages = $r->boolean('__only_images');

        $rules = [
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];

        if (!$onlyImages) {
            $rules += [
                'title'       => ['required', 'string', 'max:255'],
                'slug'        => ['nullable', 'string', 'max:255', Rule::unique('spotlight_items', 'slug')->ignore($item->id)],
                'description' => ['nullable', 'string', 'max:600'],  // ← here
                'sort_order'  => ['nullable', 'integer', 'min:0'],
            ];
        }

        $data = $r->validate($rules);

        if (!$onlyImages) {
            if (blank($data['slug'] ?? null)) {
                $data['slug'] = Str::slug($data['title']);
            }
            $item->update($data);
        }

        if ($r->hasFile('images')) {
            $this->storeImages($r->file('images'), $item);
        }

        return redirect()
            ->route('admin.spotlights.items.index', $program)
            ->with('ok', $onlyImages ? 'Foto berhasil diunggah.' : 'Item diperbarui.');
    }

    public function destroy(SpotlightProgram $program, SpotlightItem $item)
    {
        abort_unless($item->spotlight_program_id === $program->id, 404);

        foreach ($item->images as $img) {
            if ($img->path && Storage::disk('public')->exists($img->path)) {
                Storage::disk('public')->delete($img->path);
            }
        }

        $item->images()->delete();
        $item->delete();

        return back()->with('ok', 'Item dihapus.');
    }

    public function destroyImage(SpotlightProgram $program, SpotlightItem $item, SpotlightImage $image)
    {
        abort_unless($item->spotlight_program_id === $program->id && $image->spotlight_item_id === $item->id, 404);

        if ($image->path && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        return back()->with('ok', 'Foto dihapus.');
    }

    public function updateImage(Request $r, SpotlightProgram $program, SpotlightItem $item, SpotlightImage $image)
    {
        abort_unless($item->spotlight_program_id === $program->id && $image->spotlight_item_id === $item->id, 404);

        $r->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072']]);

        if ($image->path && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $path = $r->file('image')->store('spotlight_items', 'public');
        $image->update(['path' => $path]);

        return back()->with('ok', 'Foto diganti.');
    }

    private function storeImages(array $files, SpotlightItem $item): void
    {
        foreach ($files as $file) {
            if (!$file) continue;
            $path = $file->store('spotlight_items', 'public');
            SpotlightImage::create([
                'spotlight_item_id' => $item->id,
                'path'              => $path,
                'sort_order'        => 0,
            ]);
        }
    }
}
