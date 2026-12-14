<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['category_id','name','price','stock',];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
    $imagePath = $this->mainImage?->image_url;

    return $imagePath
        ? asset('storage/' . $imagePath)
        : null;
    }
    
      public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function mainImage()
    {
         return $this->hasOne(ProductMainImage::class);
    }

    public function galleries()
    {
        return $this->hasMany(ProductGalleryImage::class);
    }

    public function saleDetails()
    {
    return $this->hasMany(SaleDetail::class);
    }
}
