<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeaderSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeaderSlideController extends Controller
{
    /** URL tujuan setelah aksi (dashboard + anchor #header) */
    private function toHeader()
    {
        // kalau route name dashboard kamu berbeda, ganti 'admin.dashboard'
        return redirect()->to(route('admin.dashboard') . '#header');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'       => ['nullable', 'string', 'max:150'],
            'subtitle'    => ['nullable', 'string', 'max:200'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'button_url'  => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['nullable', 'integer'],
            'is_active'   => ['nullable', 'boolean'],
            'image'       => ['required', 'image', 'max:4096'],
        ]);

        $data['image_path'] = $r->file('image')->store('header-slides', 'public');
        $data['is_active']  = (bool) $r->boolean('is_active', true);

        HeaderSlide::create($data);

        // penting: redirect ke #header (bukan back())
        return $this->toHeader()->with('ok', 'Slide ditambahkan.');
    }

    public function update(Request $r, HeaderSlide $header_slide)
    {
        $data = $r->validate([
            'title'       => ['nullable', 'string', 'max:150'],
            'subtitle'    => ['nullable', 'string', 'max:200'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'button_url'  => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['nullable', 'integer'],
            'is_active'   => ['nullable', 'boolean'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);

        if ($r->hasFile('image')) {
            if ($header_slide->image_path && Storage::disk('public')->exists($header_slide->image_path)) {
                Storage::disk('public')->delete($header_slide->image_path);
            }
            $data['image_path'] = $r->file('image')->store('header-slides', 'public');
        }

        $data['is_active'] = (bool) $r->boolean('is_active', $header_slide->is_active);

        $header_slide->update($data);

        return $this->toHeader()->with('ok', 'Slide diperbarui.');
    }

    public function destroy(HeaderSlide $header_slide)
    {
        if ($header_slide->image_path && Storage::disk('public')->exists($header_slide->image_path)) {
            Storage::disk('public')->delete($header_slide->image_path);
        }
        $header_slide->delete();

        return $this->toHeader()->with('ok', 'Slide dihapus.');
    }

    public function toggle(HeaderSlide $slide)
    {
        $slide->is_active = ! $slide->is_active;
        $slide->save();

        return $this->toHeader()->with('ok', 'Status diubah.');
    }

    // terima array orders: [{id:1, order:0}, ...]
    public function reorder(Request $r)
    {
        foreach ($r->input('orders', []) as $row) {
            if (!isset($row['id'])) continue;
            HeaderSlide::where('id', $row['id'])->update([
                'sort_order' => (int)($row['order'] ?? 0),
            ]);
        }

        return $this->toHeader()->with('ok', 'Urutan disimpan.');
    }
}
