<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpotlightImage extends Model
{
    protected $fillable = [
        'spotlight_item_id',
        'path',
        'caption',
        'sort_order',
    ];

    public function item()
    {
        return $this->belongsTo(SpotlightItem::class, 'spotlight_item_id');
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
}
