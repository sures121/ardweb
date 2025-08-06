<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function create()
    {
        return view('/dashboard/site/create');
    }

    public function store(Request $request)
    {
        $site = new Site();
        $site->general = json_encode($request->only('mobile_primary', 'mobile_secondary'));
        $site->social = json_encode($request->only('facebook', 'twitter'));
        $site->save();
    }
    public function edit()
    {
        $data = Site::first();
        return view('/dashboard/site/edit', [
            'general' => json_decode($data->general),
            'social' => json_decode($data->social)
        ]);
    }

    public function update(Request $request)
    {
        Site::truncate();
        $site = new Site();
        $site->general = json_encode($request->only('mobile_primary', 'mobile_secondary'));
        $site->social = json_encode($request->only('facebook', 'twitter'));
        $site->save();
    }
}
