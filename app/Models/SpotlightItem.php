<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SpotlightItem extends Model
{
    protected $fillable = [
        'spotlight_program_id',
        'title',
        'slug',
        'description',   // <- actual column (we’ll alias it as excerpt)
        'cover_image',
        'sort_order',
        'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    // ----- Relationships -----
    public function program()
    {
        return $this->belongsTo(SpotlightProgram::class, 'spotlight_program_id');
    }

    public function images()
    {
        return $this->hasMany(SpotlightImage::class)->orderBy('sort_order')->orderBy('id');
    }

    // ----- Accessors/Mutators: alias excerpt <-> description -----
    public function getExcerptAttribute(): ?string
    {
        return $this->description;
    }

    public function setExcerptAttribute($value): void
    {
        $this->attributes['description'] = $value;
    }

    // Optional helper (kept from your file)
    public function getCoverUrlAttribute()
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    protected static function booted()
    {
        static::creating(function ($m) {
            if (empty($m->slug)) {
                $m->slug = Str::slug($m->title) . '-' . Str::random(5);
            }
        });
    }
}
