@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="card-title"><i class="fas fa-plus"></i> Thêm danh mục</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.categories.create') }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <!-- Tên danh mục -->
                <div class="mb-3">
                    <label class="form-label" for="name"><strong>Tên danh mục</strong></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nhập tên danh mục..." required />
                    @error('name')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Upload hình ảnh -->
                <div class="mb-3">
                    <label class="form-label" for="image"><strong>Hình ảnh</strong> <span class="text-muted">(Không bắt buộc)</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" />
                    @error('image')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Nút thêm danh mục -->
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu danh mục
                </button>
                <a href="{{ route('admin.categories') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
