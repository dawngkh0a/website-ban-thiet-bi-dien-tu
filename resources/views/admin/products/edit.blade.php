@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-edit"></i> Chỉnh sửa sản phẩm</h3>
        <a href="{{ route('admin.products') }}"></a>
    </div>
    <div class="card-body">
    <form action="{{ route('admin.products.edit', ['id' => $product->id, 'page' => request('page', 1)]) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="page" value="{{ request('page') }}">

            <div class="mb-3">
                <label class="form-label" for="name">Tên sản phẩm</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name', $product->name) }}" required />
                @error('name')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="categories_id">Danh mục</label>
                <select name="categories_id" id="categories_id" class="form-control" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->categories_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="brands_id">Thương hiệu</label>
                <select name="brands_id" id="brands_id" class="form-control" >
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ $product->brands_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="description">Mô tả sản phẩm</label>
                <textarea name="description" id="description"
                    class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="price">Giá</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price"
                    value="{{ old('price', $product->price) }}" required />
                @error('price')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="stock">Số lượng kho</label>
                <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock"
                    value="{{ old('stock', $product->stock) }}" required />
                @error('stock')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="images">Hình ảnh</label>
                <input type="file" class="form-control @error('images') is-invalid @enderror" id="images"
                    name="images[]" multiple accept="image/*" onchange="previewImages()">
                @error('images')
                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>

            <!-- Hiển thị ảnh hiện tại -->
            <div id="preview" class="d-flex flex-wrap">
                @foreach ($product->images as $image)
                <div class="position-relative d-inline-block m-2">
                    <img src="{{ asset('storage/app/' . $image->image_path) }}" width="80" class="img-thumbnail">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 start-0 px-2 py-1"
                        style="border-radius: 50%; transform: translate(-30%, -30%);"
                        onclick="removeImage(this, '{{ $image->id }}')">
                        &times;
                    </button>
                </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Cập nhật sản phẩm</button>
            <a href="{{ route('admin.products',['page' => request('page')]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </form>
    </div>
</div>
@endsection

<script>
function previewImages() {
    var preview = document.getElementById('preview');
    var files = document.getElementById('images').files;

    if (files.length > 0) {
        Array.from(files).forEach(file => {
            var reader = new FileReader();
            reader.onload = function(event) {
                var div = document.createElement("div");
                div.classList.add("position-relative", "d-inline-block", "m-2");

                var img = document.createElement("img");
                img.src = event.target.result;
                img.width = 100;
                img.classList.add("img-thumbnail");

                // Tạo nút xóa ảnh
                var btn = document.createElement("button");
                btn.innerHTML = "&times;";
                btn.classList.add("btn", "btn-danger", "btn-sm", "position-absolute", "top-0", "start-0", "px-2", "py-1");
                btn.style.borderRadius = "50%";
                btn.style.transform = "translate(-30%, -30%)";

                btn.onclick = function() {
                    div.remove(); // Xóa ảnh khỏi danh sách xem trước
                };

                div.appendChild(img);
                div.appendChild(btn);
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}
// Hàm xóa ảnh cũ (sẽ xử lý trong controller để xóa ảnh từ database)
function removeImage(button, id) {
    if (confirm("Bạn có chắc chắn muốn xóa ảnh này?")) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch(`/products/deleteImage/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.closest('.position-relative').remove();
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error("Lỗi khi gửi yêu cầu:", error);
            alert("Có lỗi xảy ra khi xóa ảnh!");
        });
    }
}
</script>