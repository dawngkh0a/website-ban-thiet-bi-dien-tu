@extends('layouts.app')

@section('title', 'Chỉnh sửa người dùng')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Chỉnh sửa người dùng</h3>
    </div>

    <form action="{{ route('admin.users.edit', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <!-- Tên -->
            <div class="form-group">
                <label for="name">Tên</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <!-- Email (readonly) -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" value="{{ $user->email }}" readonly>
            </div>

            <!-- Số điện thoại -->
            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <!-- Địa chỉ -->
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                @error('address') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <!-- Ảnh đại diện -->
            <div class="form-group">
                <label for="avatar">Ảnh đại diện</label>
                @if ($user->avatar)
                <div>
                    <img src="{{ asset('storage/app/public/' . $user->avatar) }}" alt="Avatar" class="img-thumbnail"
                        width="100">
                </div>
                @endif
                <input type="file" name="avatar" class="form-control">
                @error('avatar') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <!-- Vai trò -->
            <div class="form-group">
                <label for="role_id">Vai trò</label>
                <select name="role_id" class="form-control select2" required>
                    @foreach ($roles as $role)
                    <!-- Kiểm tra nếu người dùng hiện tại là admin và không cho phép chỉnh sửa vai trò admin -->
                    <option value="{{ $role->id }}"
                        {{ old('role_id', $user->role_id) == $role->id && !(auth()->user()->id == $user->id && $role->id == 1) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                    @endforeach
                </select>
                @error('role_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>


            <!-- Nút lưu -->
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
            </div>
    </form>
</div>

@endsection