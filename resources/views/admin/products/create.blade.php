@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title"><i class="fas fa-box"></i> Thêm sản phẩm</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.create') }}" method="post" enctype="multipart/form-data">
            @csrf
            
            <!-- Tên sản phẩm -->
            <div class="mb-3">
                <label class="form-label" for="name">Tên sản phẩm</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required />
                @error('name')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Chọn danh mục -->
            <div class="mb-3">
                <label for="categories_id">Danh mục</label>
                <select name="categories_id" id="categories_id" class="form-control" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('categories_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Chọn thương hiệu -->
            <div class="mb-3">
                <label for="brands_id">Thương hiệu</label>
                <select name="brands_id" id="brands_id" class="form-control" >
                    <option value="">-- Không có thương hiệu --</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brands_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Mô tả sản phẩm -->
            <div class="mb-3">
                <label for="description">Mô tả sản phẩm</label>
                <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <!-- Giá sản phẩm -->
            <div class="mb-3">
                <label class="form-label" for="price">Giá</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" required />
                @error('price')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Số lượng kho -->
            <div class="mb-3">
                <label class="form-label" for="stock">Số lượng kho</label>
                <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock') }}" required />
                @error('stock')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Ảnh sản phẩm -->
            <div class="mb-3">
                <label class="form-label" for="images">Hình ảnh</label>
                <input type="file" class="form-control @error('images') is-invalid @enderror"
                    id="images" name="images[]" multiple onchange="previewImages()" />
                @error('images')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Khu vực hiển thị ảnh xem trước -->
            <div id="preview" class="d-flex flex-wrap mb-3"></div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Thêm sản phẩm</button>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
        </form>
    </div>
</div>
@endsection
     <script>
        function previewImages() {
            var preview = document.getElementById('preview');
            preview.innerHTML = ""; // Xóa ảnh cũ trước khi hiển thị ảnh mới

            var files = document.getElementById('images').files;
            if (files.length > 0) {
                Array.from(files).forEach(file => {
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        // Tạo div chứa ảnh + nút xóa
                        var div = document.createElement("div");
                        div.classList.add("position-relative", "d-inline-block", "me-2", "mb-2");
                        div.style.margin = "10px"; // Tạo khoảng cách giữa các ảnh
                        // Tạo ảnh
                        var img = document.createElement("img");
                        img.src = event.target.result;
                        img.style.width = "100px";
                        img.style.borderRadius = "5px";
                        img.style.boxShadow = "0px 0px 5px #aaa";
                        img.classList.add("img-thumbnail");

                        // Tạo nút Xóa
                        var btn = document.createElement("button");
                        btn.innerHTML = "&times;"; // Ký tự "x"
                        btn.classList.add("btn", "btn-danger", "btn-sm", "position-absolute", "top-0", "start-0", "px-2", "py-1");
                        btn.style.borderRadius = "50%";
                        btn.style.transform = "translate(-30%, -30%)";
                        btn.onclick = function() {
                            div.remove(); // Xóa ảnh khỏi giao diện
                        };

                        // Gắn nút vào div chứa ảnh
                        div.appendChild(img);
                        div.appendChild(btn);
                        preview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>