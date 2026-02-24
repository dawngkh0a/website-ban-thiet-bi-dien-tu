@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title"><i class="fas fa-user-shield"></i> Chỉnh sửa vai trò</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.roles.edit', $role->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="name">Tên vai trò</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Cập nhật</button>
            <a href="{{ route('admin.roles') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </form>
    </div>
</div>
@endsection
