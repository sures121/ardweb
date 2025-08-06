<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\SessionCart;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;


class FrontController extends Controller
{
    public function index()
    {

        $slider = Slider::all();
        $trends = Product::where('is_featured', 1)->get();
        $categories = Category::where('is_featured', 1)->get();
        return view('front.home', [
            'slider' => $slider,
            'trends' => $trends,
            'categories' => $categories
        ]);
    }

    public function product($permalink)
    {
        $product = Product::where(['permalink' => $permalink, 'status' => 1])->first();
        if ($product) {
            return view('front.product', [
                'product' => $product
            ]);
        } else {
            return $this->category($permalink);
        }
    }

    public function category($permalink)
    {
        $category = Category::where(['permalink' => $permalink, 'status' => 1])->first();
        return view('front.category', [
            'category' => $category,
        ]);
    }

    public function categoryBrand($category, $brand)
    {
        $category = Category::where('permalink', $category)->first();
        return view('front.categoryBrand', [
            'category' => $category,
            'brand' => Brand::where('permalink', $brand)->first()
        ]);
    }

    public function ajax(Request $request)
    {
        if ($request->ajax()) {
            switch ($request->action) {
                case 'search':
                    $arr = [];
                    if (isset($request->term) && isset($request->category)) {
                        $id = Category::where('title', $request->category)->pluck('id');
                        if ($id != null) {
                            $products = Product::where('category', $id)->where('title', 'like', '%' . $request->term . '%')->select(['title', 'permalink', 'id'])->get();
                            if ($products == null) {
                                return $arr;
                            }
                            foreach ($products as $product) {
                                $arr[] = [
                                    'title' => $product->title,
                                    'permalink' => $product->permalink
                                ];
                            }
                            return $arr;
                        }
                        return $arr;
                    } else if (isset($request->term)) {
                        $products = Product::where('title', 'like', '%' . $request->term . '%')->select(['title', 'permalink', 'id'])->get();
                        if ($products == null) {
                            return $arr;
                        }
                        foreach ($products as $product) {
                            $arr[] = [
                                'title' => $product->title,
                                'permalink' => $product->permalink
                            ];
                        }
                        return $arr;
                    } else {
                        return $arr;
                    }
                case 'cart':
                    if (isset($request->permalink) && isset($request->qty)) {
                        $product = Product::where('permalink', $request->permalink)->first(['id', 'price', 'title'])->toArray();
                        if (Auth::check()) {
                            $cart = Cart::where([
                                ['user_id', Auth::id()], ['product_id', $product['id']]
                            ])->first();
                            if (isset($cart)) {
                                $quantity = $cart->quantity;
                                $cart->delete();
                            }
                            $quantity = isset($quantity) ? $quantity : 0;
                            $cart = new Cart();
                            $cart->user_id = Auth::id();
                            $cart->product_id = $product['id'];
                            $cart->quantity = $request->qty + $quantity;
                            $cart->save();
                            $cart = Cart::with(['prodInfo:id,title,price'])->where('user_id',Auth::id())->get();
                            
                            return response()->json($cart);
                        } else {
                            $oldCart = Session::has('cart') ? Session::get('cart') : null;
                            $cart = new SessionCart($oldCart);
                            $cart->add($request->qty, $product, $product['id']);
                            Session::put('cart', $cart);
                            return response()->json($cart);
                        }
                    }
                    case 'cart-remove':
                    $product = Product::where('permalink',$request->permalink)->first('id');
                    Cart::where([['user_id',Auth::id()],['product_id',$product->id]])->delete();
                    break;
                default:
                    # code...
                    break;
            }
        }
    }
}
