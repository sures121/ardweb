<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MenuItem extends Model
{
    private static $items;

    use HasFactory;

    public static function categoryTree($selected = "",$parent_id = null, $sub_mark = '')
    {
        $query = MenuItem::where('parent_id', $parent_id)->orderBy('id', 'ASC')->get();
        foreach ($query as $row) {
            $title = $row['custom_title'] ?? $row['menu_title'] ;
            self::$items .= '<option ';
            if ($row['id'] == $selected) {
                self::$items .= ' selected="" ';
            }
            self::$items .= ' value="' . $row['id'] . '">' . $sub_mark . $title . '</option>';

            self::categoryTree($selected,$row['id'], $sub_mark . '-');
        }
        return self::$items;
    }
}
