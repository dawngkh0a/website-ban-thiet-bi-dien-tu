<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function getList()
    {
        $banners = Banner::paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function getCreate()
    {
        return view('admin.banners.create');
    }

    public function postCreate(Request $request)
    { 
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:banners'],
            'thumb' => ['nullable', 'image', 'max:1024']
        ]);
        // Upload hình ảnh
        $path = '';
        if ($request->hasFile('thumb')) {
            $extension = $request->file('thumb')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('banner', $request->file('thumb'), $filename);
        }
        $orm = new Banner();
        // Gán dữ liệu từ request vào các thuộc tính của model
        $orm->name = $request->name;
        $orm->name_slug = Str::slug($request->name, '-');
        if (!empty($path)) $orm->thumb = $path;
        $orm->url = $request->url ?? null; // Đường dẫn URL (nullable)
        $orm->sort_by = $request->sort_by ?? 0; // Giá trị sort_by (mặc định là 0 nếu không có)
        $orm->active = $request->active ?? 1; // Trạng thái active (mặc định là 1 nếu không có)

        // Lưu vào cơ sở dữ liệu
        $orm->save();
        return redirect()->route('admin.banners');
    }

    public function getEdit($id)
    {
        $banners = Banner::find($id);
        return view('admin.banners.edit', compact('banners'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:banners,name,' . $id],
            'thumb' => ['nullable', 'image', 'max:1024']
        ]);
        // Upload hình ảnh
        $path = '';
        if ($request->hasFile('thumb')) {
            // Xóa file cũ
            $orm = Banner::find($id);
            if (!empty($orm->thumb)) Storage::delete($orm->thumb);

            // Upload file mới
            $extension = $request->file('thumb')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('banner', $request->file('thumb'), $filename);
        }
        $orm = Banner::find($id);
        $orm->name = $request->name;
        $orm->name_slug = Str::slug($request->name, '-');
        if (!empty($path)) $orm->thumb = $path;
        $orm->url = $request->url ?? null; // Đường dẫn URL (nullable)
        $orm->sort_by = $request->sort_by ?? 0; // Giá trị sort_by (mặc định là 0 nếu không có)
        $orm->active = $request->active ?? 1; // Trạng thái active (mặc định là 1 nếu không có)

        $orm->save();

        return redirect()->route('admin.banners');
    }
    public function getDelete($id)
    {
        $orm = Banner::find($id);

         // Xóa ảnh từ storage
        if ($orm->thumb) {
        Storage::delete($orm->thumb);
    }

        $orm->delete();
        

        return redirect()->route('admin.banners');
    }
}
