<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'image',
        'price',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'price'     => 'float',
        'stock'     => 'integer',
        'is_active' => 'boolean',
    ];

    // Virtual field appended to JSON output
    protected $appends = ['image_url'];

    // Relationship: product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor: returns absolute URL to the image
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return asset('storage/' . $this->image);
    }
}
