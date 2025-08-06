<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['title', 'permalink', 'is_featured', 'new_product', 'product-colors', 'product-available', 'product-code', 'price', 'discount', 'date-of-expiry', 'stock', 'category', 'description', 'image', 'gallery', 'meta_title', 'meta_description', 'meta_keyword', 'meta_robot', 'status'];

    public function categoryInfo()
    {
        return $this->hasOne(Category::class, 'id', 'category');
    }

    public function productFeature()
    {
        return $this->hasMany(Feature::class, 'product_id', 'id');
    }
}
