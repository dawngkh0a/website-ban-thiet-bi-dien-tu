<?php 
namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller {
    public function getList() {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function getCreate() {
        return view('admin.roles.create');
    }

    public function postCreate(Request $request) {
        $request->validate(['name' => 'required|unique:roles']);
        Role::create($request->all());
        return redirect()->route('admin.roles');
    }

    public function getEdit($id) {
        $role = Role::findOrFail($id); // Lấy thông tin vai trò từ database
        return view('admin.roles.edit', compact('role'));
    }

    public function postEdit(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();
        return redirect()->route('admin.roles');

    }

    public function getDelete($id) {
        $role = Role::findOrFail($id); // Lấy thông tin vai trò từ database
        $role->delete();
        return redirect()->route('admin.roles');
    }
}
