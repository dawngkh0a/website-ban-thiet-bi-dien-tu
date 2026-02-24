<?php
namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function getList()
    {
        $brands = Brand::all();
        return view('admin.brands.index', compact('brands'));
    }

    public function getCreate()
    {
        return view('admin.brands.create');
    }

    public function postCreate(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $path = '';
        if ($request->hasFile('image')) {
            $extension = $request->file('image')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('brands', $request->file('image'), $filename);
        }

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name, '-');
        if (!empty($path)) $brand->image = $path;
        $brand->save();

        return redirect()->route('admin.brands');
    }

    public function getEdit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name,' . $id],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $brand = Brand::findOrFail($id);
        $path = $brand->image;

        if ($request->hasFile('image')) {
            if (!empty($brand->image)) Storage::delete($brand->image);

            $extension = $request->file('image')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('brands', $request->file('image'), $filename);
        }

        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name, '-');
        if (!empty($path)) $brand->image = $path;
        $brand->save();

        return redirect()->route('admin.brands');
    }

    public function getDelete($id)
    {
        $brand = Brand::findOrFail($id);
        if (!empty($brand->image)) Storage::delete($brand->image);
        $brand->delete();
        return redirect()->route('admin.brands');
    }
}
