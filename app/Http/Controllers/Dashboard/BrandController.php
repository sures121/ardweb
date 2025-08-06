<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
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
        return view('dashboard.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $brand = new Brand;
        $brand->title            =   $request->title;
        $brand->permalink        =   $request->permalink ?? permalink('brands', $request->title);
        $brand->detail           =   $request->detail;
        $brand->is_featured      =   $request->is_featured;
        $brand->image            =   $request->image;
        $brand->meta_title       =   $request->meta_title;
        $brand->meta_description =   $request->meta_description;
        $brand->meta_keyword     =   $request->meta_keyword;
        $brand->meta_robot       =   $request->meta_robot;
        $brand->save();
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
        $brand = Brand::find($id);
        return view('dashboard.brand.edit', [
            'brand' => $brand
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
        $brand = Brand::findorfail($id);
        $brand->title            =   $request->title;
        $brand->permalink        =   $request->permalink ?? permalink('brands', $request->title);
        $brand->detail           =   $request->detail;
        $brand->is_featured      =   $request->is_featured;
        $brand->image            =   $request->image;
        $brand->meta_title       =   $request->meta_title;
        $brand->meta_description =   $request->meta_description;
        $brand->meta_keyword     =   $request->meta_keyword;
        $brand->meta_robot       =   $request->meta_robot;
        $brand->update();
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
