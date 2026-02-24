@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5><i class="fas fa-edit"></i> Sửa Banner</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.banners.edit', ['id' => $banners->id]) }}" method="post" enctype="multipart/form-data">
            @csrf

            <!-- Tiêu đề -->
            <div class="form-group">
                <label for="name"><i class="fas fa"></i> Tiêu đề</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ $banners->name }}" required />
                @error('name')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Đường dẫn -->
            <div class="form-group">
                <label for="url"><i class="fas fa-link"></i> Đường dẫn</label>
                <input type="text" class="form-control" id="url" name="url" value="{{ $banners->url }}">
            </div>

            <!-- Hình ảnh -->
            <div class="form-group">
                <label for="thumb"><i class="fas fa-image"></i> Hình ảnh</label>
                @if(!empty($banners->thumb))
                <div class="mb-2">
                    <img class="rounded img-thumbnail" src="{{ asset('storage/app/' . $banners->thumb) }}" width="120" />
                    <p class="text-danger small">Bỏ trống nếu muốn giữ nguyên ảnh cũ.</p>
                </div>
                @endif
                <input type="file" class="form-control @error('thumb') is-invalid @enderror" id="thumb" name="thumb" />
                @error('thumb')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Sắp xếp -->
            <div class="form-group">
                <label for="sort_by"><i class="fas fa-sort-numeric-up"></i> Sắp Xếp</label>
                <input type="number" name="sort_by" class="form-control" id="sort_by" value="{{ $banners->sort_by }}">
            </div>

            <!-- Trạng thái kích hoạt -->
            <div class="form-group">
                <label><i class="fas fa-toggle-on"></i> Kích Hoạt</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="1" id="active" name="active"
                        {{ $banners->active == 1 ? 'checked' : '' }}>
                    <label for="active" class="form-check-label">Có</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="0" id="no_active" name="active"
                        {{ $banners->active == 0 ? 'checked' : '' }}>
                    <label for="no_active" class="form-check-label">Không</label>
                </div>
            </div>

            <!-- Nút Submit -->
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Cập nhật
            </button>
            <a href="{{ route('admin.banners') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </form>
    </div>
</div>
@endsection
