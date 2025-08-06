<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $menuItem = MenuItem::where('menu_id', 1)->orderBy('menu_order')->get();
        return view('dashboard.menu.index', [

            'menu' =>   $menuItem
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {

        return view('dashboard.menu.create', [
            'id' => $id
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $menu = new MenuItem;
        $menu->menu_id = $id;
        if (isset($request->link_to)) {
            $linkto = explode(",", $request->link_to);
            $menu->menu_link = $linkto[0];
            $menu->menu_title = $linkto[1];
        }
        $menu->dbname = $request->link_from;
        $menu->parent_id = $request->parent_link;
        $menu->link_type = $request->link_type;
        $menu->custom_title = $request->custom_title;
        $menu->menu_class = $request->custom_class;
        $menu->custom_link = $request->custom_url;
        $menu->menu_order = 1;
        $menu->save();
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

        $menu = MenuItem::findorFail($id);
        $class = 'App\\Models\\' . $menu->dbname;
        $data = new $class;
        $val = $data->select('id', 'title')->get();
        return view('dashboard.menu.edit', [
            'menuItem' => $menu,
            'val' => $val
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $menuitem = MenuItem::find($id);
        $menuitem->delete();
    }

    public function ajax(Request $request)
    {
        $class = 'App\\Models\\' . $request->action;
        $data = new $class;
        return json_encode($data->select('id', 'title')->get());
    }

    public function order(Request $request)
    {
        $position = $request->menu_order;
        foreach ($position as $p) {
            $change_index = $p[0]; //update id
            $newPosition = $p[1]; //new position
            MenuItem::where('id', $change_index)->update(['menu_order' => $newPosition]);
        }
        return "success";
    }
}
