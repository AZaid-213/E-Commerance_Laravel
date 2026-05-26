<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'brand',
        'quantity',
        'colors',
        'sizes',
        'category',
    ];

    protected $casts = [
        'colors' => 'array',
        'sizes' => 'array',
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            // If image path starts with 'storage/', it's already formatted correctly
            if (strpos($this->image, 'storage/') === 0) {
                return asset($this->image);
            }
            // If image path starts with 'products/', it's stored in storage
            if (strpos($this->image, 'products/') === 0) {
                return Storage::url($this->image);
            }
            // Otherwise, it's a direct path like 'img/p1.jpeg'
            return asset($this->image);
        }
        // Return a placeholder image URL
        return 'https://via.placeholder.com/400x400/667eea/ffffff?text=' . urlencode($this->name ?? 'Product');
    }

    public function getImageAttribute($value)
    {
        // If no image is set, return a placeholder
        if (!$value) {
            return 'https://via.placeholder.com/400x400/667eea/ffffff?text=' . urlencode($this->name ?? 'Product');
        }
        
        // Check if it's a local image path and if the file exists
        if (strpos($value, 'img/') === 0) {
            $fullPath = public_path($value);
            if (!file_exists($fullPath)) {
                // Return placeholder if local image doesn't exist
                return 'https://via.placeholder.com/400x400/667eea/ffffff?text=' . urlencode($this->name ?? 'Product');
            }
        }
        
        return $value;
    }
}
