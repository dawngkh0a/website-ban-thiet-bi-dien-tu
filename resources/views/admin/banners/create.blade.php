@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-plus"></i> Thêm Banner</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.banners.create') }}" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Tiêu đề -->
            <div class="form-group">
                <label for="name"><i class="fas fa-head"></i> Tiêu đề</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required />
                @error('name')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Đường dẫn -->
            <div class="form-group">
                <label for="url"><i class="fas fa-link"></i> Đường dẫn</label>
                <input type="text" class="form-control" id="url" name="url" value="{{ old('url') }}">
            </div>

            <!-- Hình ảnh -->
            <div class="form-group">
                <label for="thumb"><i class="fas fa-image"></i> Hình ảnh</label>
                <input type="file" class="form-control @error('thumb') is-invalid @enderror" id="thumb" name="thumb" />
                @error('thumb')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Sắp xếp -->
            <div class="form-group">
                <label for="sort_by"><i class="fas fa-sort-numeric-up"></i> Sắp Xếp</label>
                <input type="number" name="sort_by" value="1" class="form-control">
            </div>

            <!-- Trạng thái kích hoạt -->
            <div class="form-group">
                <label><i class="fas fa-toggle-on"></i> Kích Hoạt</label>
                <div class="custom-control custom-radio">
                    <input class="custom-control-input" value="1" type="radio" id="active" name="active" checked>
                    <label for="active" class="custom-control-label">Có</label>
                </div>
                <div class="custom-control custom-radio">
                    <input class="custom-control-input" value="0" type="radio" id="no_active" name="active">
                    <label for="no_active" class="custom-control-label">Không</label>
                </div>
            </div>

            <!-- Nút Submit -->
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Thêm vào CSDL
            </button>
            <a href="{{ route('admin.banners') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </form>
    </div>
</div>
@endsection
