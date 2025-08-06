<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Menu extends Model
{
    use HasFactory;
    // private static $items;
    // public static $menu_items = '';

    public static function loadMenu($data, $parent_id = null)
    {

        foreach ($data as $key => $value) {
            if ($value->parent_id == $parent_id) {
                self::htmlMenu($data, $value);
            }
        }
    }

    private static function htmlMenu($data, $menu)
    {

        if (!is_null($menu->custom_title)) {
            $menuTitle = $menu->custom_title;
            // $menuClass = $menu->menu_class;
        } else {
            $title = DB::table($menu->dbname)->where('id', '=', $menu->menu_link)->first();
            $menuTitle = $title->title;
        }
        $count = 0;
        foreach ($data as $key => $value) {

            if ($value->parent_id == $menu->id) {
                $count++;
            }
        }

        if ($count > 0) {
            echo '<li class="nav-item dropdown ' . $menu->menu_class . '"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">' . $menuTitle . '</a><ul class="dropdown-menu">';
            self::loadMenu($data, $menu->id);
            echo '</ul></li>';
        } else {
            echo '<li class="nav-item test-suresh"><a class="nav-link" href="#">' . $menuTitle . '</a></li>';
            echo '';
        }
    }

    public static function loadAdminMenu($data, $parent_id = null)
    {

        foreach ($data as $key => $value) {
            if ($value->parent_id == $parent_id) {
                self::adminMenu($data, $value);
            }
        }
    }

    private static function adminMenu($data, $menu)
    {
        if (!is_null($menu->custom_title)) {
            $menuTitle = $menu->custom_title;
        } else {
            $title = DB::table($menu->dbname)->where('id', '=', $menu->menu_link)->first();
            $menuTitle = $title->title;
        }
        $count = 0;
        foreach ($data as $key => $value) {

            if ($value->parent_id == $menu->id) {
                $count++;
            }
        }
        if ($count > 0) {
            echo '<li data-id="' . $menu->id . '" data-position="' . $menu->menu_order . '" class="sidebar-item list-unstyled ' . $menu->menu_class . '">
            <div class="sidebar-link" style="background: transparent;border-left: 0;color: #000;"><span>' . $menuTitle . '</span>
            <a class="float-end" href="' . route('menu.edit', $menu->id) . '">Edit</a> 
            <form class="d-inline" action="' . route('menu.destroy', $menu->id) . '" method="post" onsubmit="return confirm(' . "'really want to delete'" . ');">
            ' . method_field('DELETE') . '
            <input type="hidden" name="_token" value="' . csrf_token() . '" />
            <button type="submit" class="btn btn-outline-secondary border-0 delete-product">
                <i class="" data-feather="trash"></i>
            </button>
        </form>
            </div><ul class="dd-list sidebar-dropdown list-unstyled">';
            self::loadAdminMenu($data, $menu->id);
            echo '</ul></li>';
        } else {
            echo '<li data-id="' . $menu->id . '" data-position="' . $menu->menu_order . '" class="sidebar-item list-unstyled">
            <div class="sidebar-link" style="background: transparent;border-left: 0;color: #000;"><span>' . $menuTitle . '</span><a class="float-end" href="' . route('menu.edit', $menu->id) . '">Edit</a></div></li>';
            echo '';
        }
    }
}
