@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-user"></i> Thông tin chi tiết người dùng</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Cột hiển thị thông tin -->
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tr>
                            <th>Tên</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Số điện thoại</th>
                            <td>{{ $user->phone }}</td>
                        </tr>
                        <tr>
                            <th>Địa chỉ</th>
                            <td>{{ $user->address }}</td>
                        </tr>
                        <tr>
                            <th>Vai trò</th>
                            <td>
                                <span class="badge bg-success">{{ $user->role->name ?? 'Chưa có vai trò' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- Cột hiển thị Avatar -->
                <div class="col-md-4 text-center">
                    <h5>Ảnh đại diện</h5>
                    <img class="rounded-circle"
                    src="{{ $user->avatar ? asset('storage/app/public/' . $user->avatar) : asset('default-avatar.png') }}"
                         alt="Avatar" style="width: 150px; height: 150px; object-fit: cover;" />
                </div>
            </div>
        </div>
    </div>
</div>
@endsection