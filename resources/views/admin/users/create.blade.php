@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-user-plus"></i> Thêm người dùng</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.users.create') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Cột 1: Thông tin cơ bản -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Tên người dùng</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="role_id">Vai trò</label>
                            <select name="role_id" class="form-control">
                                <option value="">-- Chọn vai trò --</option>
                                @if(isset($roles) && $roles->count() > 0)
                                @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') == $role->id || $role->name == 'customer' ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                                @endforeach
                                @else
                                <option value="">Không có vai trò nào</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <!-- Cột 2: Thông tin bổ sung -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="address">Địa chỉ</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="avatar">Ảnh đại diện</label>
                            <input type="file" name="avatar" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Thêm người dùng
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection