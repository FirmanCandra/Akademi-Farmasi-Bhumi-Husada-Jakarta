<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpotlightProgram extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'icon_class',
        'excerpt',
        'content',
        'button_text',
        'button_url',
        'sort_order',
        'is_active',
        'featured_image',
    ];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function items()
    {
        return $this->hasMany(\App\Models\SpotlightItem::class)->orderBy('sort_order')->orderBy('id');
    }


    // URL siap pakai untuk blade
    public function getImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }
}
