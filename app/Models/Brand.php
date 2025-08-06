<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    protected $fillable = ['title','permalink','is_featured','category_id','detail','image','meta_title','meta_description','meta_keyword','meta_robot','status','order'];
}
