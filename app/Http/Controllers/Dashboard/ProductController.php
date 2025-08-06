<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Product;
use App\Models\ProductCategoryRel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (isset($_GET['trash'])) {
            $product = Product::onlyTrashed()
                ->orderBy('order')
                ->get();
            return view(
                'dashboard.product.index',
                [
                    'products' => $product
                ]
            );
        } else {
            $product = Product::orderBy('order')->get();
            return view(
                'dashboard.product.index',
                [
                    'products' => $product
                ]
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all('id', 'title');
        return view('dashboard.product.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $product = new Product();
        $product->title = $request->title;
        $product->permalink = $request->permalink ?? permalink('products', $request->title);
        $product->is_featured = $request->is_featured;
        $product->new_product = $request->new_product;
        $product->product_colors = serialize($request->product_colors);
        $product->product_available = $request->product_available;
        $product->product_code = $request->product_code;
        $product->price = intval($request->price);
        $product->image = $request->gally;
        $product->gallery = serialize($request->gallery);
        $product->discount = $request->discount;
        $product->date_of_expiry = $request->date_of_expiry;
        $product->stock = $request->stock;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->meta_keyword = $request->meta_keyword;
        $product->meta_robot = $request->meta_robot;
        $product->save();
        if (isset($request->multiple_category)) {
            $data = [];
            foreach ($request->multiple_category as $category) {
                $data[] = [
                    'category_id' => $category,
                    'product_id' => $product->id
                ];
            }
            ProductCategoryRel::insert($data);
        }
        if (isset($request->feature_title) || isset($request->feature_detail)) {
            $feature = [];
            foreach ($request->feature_title as $key => $title) {
                $feature[] = [
                    'feature_title' => $title,
                    'feature_detail' => $request->feature_detail[$key],
                    'product_id' => $product->id
                ];
            }
            Feature::insert($feature);
        }
        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {

        return view('dashboard.product.edit', [
            'product' => $product,
            'category' => Category::categoryTree(array($product->category)),
            'features' => Feature::where('product_id', $product->id)->get(),
            'mcategory' => ProductCategoryRel::where('product_id', $product->id)->pluck('category_id')->all(),
            'values' => Category::all('id','title'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $product->title = $request->title;
        $product->permalink = $request->permalink ?? permalink('products', $request->title);
        $product->is_featured = $request->is_featured;
        $product->new_product = $request->new_product;
        $product->product_colors = serialize($request->product_colors);
        $product->product_available = $request->product_available;
        $product->product_code = $request->product_code;
        $product->price = intval($request->price);
        $product->image = $request->gally;
        $product->gallery = serialize($request->gallery);
        $product->discount = $request->discount;
        $product->date_of_expiry = $request->date_of_expiry;
        $product->stock = $request->stock;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->meta_keyword = $request->meta_keyword;
        $product->meta_robot = $request->meta_robot;
        $product->update();
        if (isset($request->feature_title) || isset($request->feature_detail)) {
            Feature::where('product_id', $product->id)->delete();
            $feature = [];
            foreach ($request->feature_title as $key => $title) {
                $feature[] = [
                    'feature_title' => $title,
                    'feature_detail' => $request->feature_detail[$key],
                    'product_id' => $product->id
                ];
            }
            Feature::insert($feature);
        }
        return redirect()->action([ProductController::class, 'edit'], ['product' => $product->id])
            ->with('status', 'Profile updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::withTrashed()->findorfail($id);
        if ($product->trashed()) {
            $product->forceDelete();
        } else {
            $product->delete();
            return redirect()->action([ProductController::class, 'index'])->with('status', 'Product moved to trash');
        }
    }

    public function ajax(Request $request)
    {
        $posts = Product::all();
        foreach ($posts as $post) {

            foreach ($request->order as $order) {

                if ($order['id'] == $post->id) {
                    $post->order = $order['position'];
                    $post->update();
                }
            }
        }



        return response()->json(['status' => '200']); // Status code here
    }
}