<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function getList()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function getCreate()
    {
        return view('admin.categories.create');
    }

    public function postCreate(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $path = '';
        if ($request->hasFile('image')) {
            $extension = $request->file('image')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('category', $request->file('image'), $filename);
        }

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name, '-');
        if (!empty($path)) $category->image = $path;
        $category->save();

        return redirect()->route('admin.categories');
    }

    public function getEdit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $id],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $category = Category::findOrFail($id);
        $path = $category->image;

        if ($request->hasFile('image')) {
            if (!empty($category->image)) Storage::delete($category->image);

            $extension = $request->file('image')->extension();
            $filename = Str::slug($request->name, '-') . '.' . $extension;
            $path = Storage::putFileAs('category', $request->file('image'), $filename);
        }

        $category->name = $request->name;
        $category->slug = Str::slug($request->name, '-');
        if (!empty($path)) $category->image = $path;
        $category->save();

        return redirect()->route('admin.categories');
    }

    public function getDelete($id)
    {
        $category = Category::findOrFail($id);
        if (!empty($category->image)) Storage::delete($category->image);
        $category->delete();
        return redirect()->route('admin.categories');
    }
}
