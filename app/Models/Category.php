<?php

namespace App\Models;

use Facade\Ignition\Support\Packagist\Package;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    private static $items;
    private static $link;
    private static $brand;

    use HasFactory;
    protected $fillable = ['title', 'parent_id', 'permalink', 'detail', 'image', 'icon', 'meta_title', 'meta_description', 'meta_keyword', 'meta_robot', 'status', 'menu_order', 'parent_id'];

    public static function categoryTree($selected = array(), $parent_id = 0, $sub_mark = '')
    {
        if (!is_array($selected)) {
            $selected = array($selected);
        }
        $query = Category::where('parent_id', $parent_id)->orderBy('id', 'ASC')->get();
        foreach ($query as $row) {
            self::$items .= '<option ';
            if (in_array($row['id'], $selected)) {
                self::$items .= ' selected="selected" ';
            }
            self::$items .= ' value="' . $row['id'] . '">' . $sub_mark . $row['title'] . '</option>';

            self::categoryTree($selected, $row['id'], $sub_mark . '-');
        }
        return self::$items;
    }




    public static function brandtree($selected = [])
    {

        self::$brand = "";
        $brands = Brand::all('id', 'title');
        foreach ($brands as $brand) {
            self::$brand .= '<option value="' . $brand->id . '"';
            if (in_array($brand->id, $selected)) {
                self::$brand .= 'selected = "selected"';
            }
            self::$brand .= '>' . $brand->title . '</option>';
        }
        return self::$brand;
    }

    public static function breadcrumb($id, $parent_id)
    {

        if ($parent_id == 0) {
            return self::$link;
        }
        $category = Category::find($parent_id);
        self::$link .= '<li class="breadcrumb-item"><a href="' . url($category->permalink) . '">' . $category->title . '</a></li>';
        self::breadcrumb($category->id, $category->parent_id);
        return self::$link;
    }

    public function productHome()
    {
        return $this->hasMany(Product::class, 'category', 'id');
    }

    public function items()
    {
        return $this->hasManyThrough(
            'App\Models\Product',
            'App\Models\ProductCategoryRel',
            'category_id', // Foreign key on users table...
            'id', // Foreign key on posts table...
            'id', // Local key on countries table...
            'product_id' // Local key on users table...
        );
    }

    public function category_brand()
    {
        return $this->hasManyThrough(
            'App\Models\Brand',
            'App\Models\BrandCategoryRel',
            'category_id', // Foreign key on users table...
            'id', // Foreign key on posts table...
            'id', // Local key on countries table...
            'brand_id' // Local key on users table...
        );
    }
}
