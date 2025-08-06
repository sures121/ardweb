<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function prodInfo()
    {
        return $this->hasOne(Product::class, 'id', 'product_id');
    }

    public function addProduct($pid, $quantity)
    {
        $cart = Cart::where([
            ['user_id', Auth::id()], ['product_id', $product['id']]
        ])->first();

        $cart->quantity = $quantity + $cart->quantity;
        $cart->save();
    }
}
