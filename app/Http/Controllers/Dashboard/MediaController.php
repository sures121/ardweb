<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Image;

class MediaController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $types = array('.', '-thumbnail.', '-resized.', '-medium.');
        $sizes = array(array('165', '165'), array('300', '350'), array('775', '900'));
        $targetPath = 'uploads/' . date("Y") . '/' . date("m") . '/';
        $file = $request->file('file');
        $fname = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension();
        $nameWithOutExt = str_replace("-", " ", $fname);
        $nameWithOutExt = str_replace('.' . $ext, '', $nameWithOutExt);
        $original = $nameWithOutExt . array_shift($types) . $ext;
        $file->move($targetPath, $original); // Move the original one first
        foreach ($types as $key => $type) {
            $newName = $nameWithOutExt . $type . $ext;
            $arr[] = $newName;
            copy($targetPath . $original, $targetPath . $newName);
            Image::make($targetPath . $newName)
                ->fit($sizes[$key][0], $sizes[$key][1])
                ->save($targetPath . $newName);
        }
        $media = new Media;
        $media->original_file   =  $original;
        $media->folder_path     =   $targetPath;
        $media->alt     =   preg_replace('/[^a-zA-Z0-9]/', ' ', $nameWithOutExt);
        $media->type = $ext;
        $media->attachment_path     =   serialize($arr);
        $media->save();
        if ($media) {
            $imagethumb = unserialize($media->attachment_path);
            $data = [
                'id' => $media->id,
                'image' => $imagethumb[0],
                'folder_path' => $media->folder_path
            ];
            return \json_encode($data);
        } else {
            $data['error'] = 'Error';
            return \json_encode($data);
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
        //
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
        $image = Media::find($id);
        if ($image) {
            $image->delete();
            echo json_encode(
                array(
                    'success' => 'Image Deleted Successfully'
                )
            );
        } else {
            echo json_encode(
                array(
                    'error' => 'Error While Deleting Image'
                )
            );
        }
    }

    public function ajax(Request $request)
    {
        $images = new Media();
        switch ($request->action) {
            case 'load_more':
                $id = $request->id;
                $last = "";
                $data = Media::where('id', '<', $id)->orderBy('id', 'DESC')->limit(3)->get();
                $cnt = count($data);
                foreach ($data as $key => $value) {
                    if (++$key == $cnt) {
                        $last = $value->id;
                    }
                    $imagethumb = unserialize($value->attachment_path);
                    $arr['images'][] = [
                        'id' => $value->id,
                        'image' => $imagethumb[0],
                        'folder_path' => $value->folder_path
                    ];
                }
                $arr['min'] = ["last-id" => $last];
                return \json_encode($arr);
                break;
            case 'newUpload':
                $lastId = $request->id;
                $medias = Media::where('id', '>', $lastId)->orderBy('id', 'DESC')->get();
                ///  $medias = $images->query("SELECT * FROM admin_medias WHERE id > $lastId ORDER BY id DESC");
                foreach ($medias as $value) {
                    $imagethumb = unserialize($value->attachment_path);
                    $arr['images'][] = [
                        'id' => $value->id,
                        'image' => $imagethumb[0],
                        'folder_path' => $value->folder_path
                    ];
                }
                return \json_encode($arr);
                break;
            default:
                # code...
                break;
        }
    }
}
