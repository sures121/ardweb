<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandCategoryRel;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $brands = Brand::all('id','title');
        return view('dashboard.category.create', [
            'category' => Category::categoryTree(),
            'brand_lists' => Category::brandtree(),
            'brands' => $brands
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $category = new Category;
        $category->title            =   $request->title;
        $category->permalink        =   $request->permalink ?? permalink('products', $request->title);
        $category->detail           =   $request->detail;
        $category->is_featured      =   $request->is_featured;
        $category->image            =   $request->image;
        $category->meta_title       =   $request->meta_title;
        $category->meta_description =   $request->meta_description;
        $category->meta_keyword     =   $request->meta_keyword;
        $category->meta_robot       =   $request->meta_robot;
        $category->parent_id        =   $request->parent_id;
        $category->icon             =   $request->icon;
        $category->save();
        if (isset($request->multiple_brand)) {
            $data = [];
            foreach ($request->multiple_brand as $brand) {
                $data[] = [
                    'category_id' => $category->id,
                    'brand_id' => $brand
                ];
            }
            BrandCategoryRel::insert($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $selected_brand = BrandCategoryRel::where('category_id',$id)->pluck('brand_id')->all();
        $category = Category::find($id);
        return view('dashboard.category.edit', [
            'category' => $category,
            'categories' => Category::categoryTree(array($category->parent_id)),
            'selected_brand' => BrandCategoryRel::where('category_id',$id)->pluck('brand_id')->all(),
            'brand_lists' => Category::brandtree($selected_brand),

        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $category = Category::findorfail($id);
        $category->title            =   $request->title;
        $category->permalink        =   $request->permalink ?? permalink('products', $request->title);
        $category->is_featured      =   $request->is_featured;
        $category->detail           =   $request->detail;
        $category->image            =   $request->image;
        $category->meta_title       =   $request->meta_title;
        $category->meta_description =   $request->meta_description;
        $category->meta_keyword     =   $request->meta_keyword;
        $category->meta_robot       =   $request->meta_robot;
        $category->parent_id        =   $request->parent_id;
        $category->icon             =   $request->icon;
        $category->update();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
