@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-warning text-white">
            <h3 class="card-title"><i class="fas fa-edit"></i> Sửa danh mục</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.categories.edit', ['id' => $category->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <!-- Tên danh mục -->
                <div class="mb-3">
                    <label class="form-label" for="name"><strong>Tên danh mục</strong></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $category->name }}" required />
                    @error('name')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Hình ảnh danh mục -->
                <div class="mb-3">
                    <label class="form-label" for="image"><strong>Hình ảnh</strong> <span class="text-muted">(Không bắt buộc)</span></label>
                    
                <!-- Hình ảnh hiện tại -->
                @if(!empty($category->image))
                    <div class="mb-2">
                    <img src="{{ asset('/storage/app/' . $category->image)}}" width="120" class="img-thumbnail"></td>
                        <span class="d-block small text-danger">Bỏ trống nếu muốn giữ nguyên ảnh cũ.</span>
                    </div>
                    @endif

                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" />
                    @error('image')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                <!-- Nút cập nhật danh mục -->
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('admin.categories') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </form>
        </div>
    </div>
</div>

<!-- Xem trước ảnh khi tải lên -->
<script>
    function previewFile() {
        const preview = document.getElementById('previewImage');
        const file = document.getElementById('image').files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
