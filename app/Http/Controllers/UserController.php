<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;



class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function getList()
    {
        $users = User::where('role_id', '!=', 1)->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function getCreate()
    {
        $roles = Role::all(); // Lấy tất cả vai trò từ database
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function postCreate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role_id = $request->role_id;
        
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar); // Xóa ảnh cũ nếu có
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
        
        $user->save();
        
        return redirect()->route('admin.users');
    }

    /**
     * Display the specified user.
     */
    

    /**
     * Show the form for editing the specified user.
     */
    public function getEdit($id)
    {
        $user = User::with('role')->findOrFail($id);
        $roles = Role::all(); 

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function postEdit(Request $request, $id)
    { 
        $user = User::findOrFail($id); // Khởi tạo $user

        $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required','string','email','max:255',],
        'phone' => 'nullable|string|max:15',
        'address' => 'nullable|string|max:255',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'role_id' => 'required|exists:roles,id',
        ]);

    // Cập nhật thông tin user
    $user->name = $request->name;
    $user->phone = $request->phone;
    $user->address = $request->address;
    $user->role_id = $request->role_id;

    // Xử lý avatar nếu có
    if ($request->hasFile('avatar')) {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar); // Xóa ảnh cũ
        }
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $avatarPath;
    }

    $user->save();

    return redirect()->route('admin.users');
    }
    
    public function getShow($id)
    {

        $user = User::with('role')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Remove the specified user from storage.
     */
    public function getDelete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users');
    }
}