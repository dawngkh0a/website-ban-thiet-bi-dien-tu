@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-warning text-white">
            <h3 class="card-title"><i class="fas fa-edit"></i> Chỉnh sửa hãng sản xuất</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.brands.edit', ['id' => $brand->id]) }}" method="post" enctype="multipart/form-data">
                @csrf

                <!-- Tên hãng -->
                <div class="mb-3">
                    <label class="form-label fw-bold" for="name"><i class="fas fa-industry"></i> Tên hãng sản xuất</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                        id="name" name="name" value="{{ $brand->name }}" required />
                    @error('name')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Hình ảnh hiện tại -->
                <div class="mb-3">
                    <label class="form-label fw-bold" for="image"><i class="fas fa-image"></i> Hình ảnh hiện tại</label>
                    @if(!empty($brand->image))
                        <div class="mb-2">
                        <img src="{{ asset('/storage/app/' . $brand->image)}}" width="120" class="img-thumbnail">
                            <p class="text-muted small">Để trống nếu không muốn thay đổi ảnh.</p>
                        </div>
                    @endif
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" />
                    @error('image')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>
                
                <!-- Nút cập nhật danh mục -->
                <div class="text-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Cập nhật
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
