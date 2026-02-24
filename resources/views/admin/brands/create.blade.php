@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-plus"></i> Thêm hãng sản xuất</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.brands.create') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Tên hãng -->
                <div class="mb-3">
                    <label class="form-label fw-bold" for="name"><i class="fas fa-industry"></i> Tên hãng sản xuất</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                        id="name" name="name" value="{{ old('name') }}" required 
                        placeholder="Nhập tên hãng sản xuất..." />
                    @error('name')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Upload hình ảnh -->
                <div class="mb-3">
                    <label class="form-label fw-bold" for="image"><i class="fas fa-image"></i> Hình ảnh<span class="text-muted">(Không bắt buộc)</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" />
                    @error('image')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Nút thêm danh mục -->
                <div class="text-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Thêm vào CSDL
                    </button>
                    <a href="{{ route('admin.brands') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
