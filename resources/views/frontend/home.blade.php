@extends('layouts.frontend')
@section('title', 'Trang chủ')
@section('content')

<div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($banners as $bnr)
        <div class="carousel-item @if($loop->first) active @endif">
            <div class="bg-faded-info rounded-3 py-4"
                style="background-image: url({{ asset('storage/app/' . $bnr->thumb) }}); background-size: cover; height: 640px;">
                <div class="container h-150">
                    <a href="#"></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Trở lại</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Tiếp theo</span>
    </button>
</div>

<!-- Danh sách thương hiệu -->
<section class="container my-4">
    <div class="tns-carousel border rounded shadow-sm">
        <div class="tns-carousel-inner px-2 py-3" data-carousel-options='{
            "nav": false, "controls": false, "autoplay": true, "autoplayTimeout": 4000, "loop": true,
            "responsive": { "0": { "items": 2 }, "360": { "items": 3 }, "600": { "items": 4 }, "991": { "items": 5 }, "1200": { "items": 6 } }
        }'>
            @foreach($brands as $brand)
            <div class="text-center">
                <a class="d-block bg-white border rounded-3 shadow-sm py-3 px-2 brand-card" href="#">
                    <img class="mx-auto brand-logo" src="{{ asset('storage/app/' . $brand->image) }}"
                        alt="{{ $brand->name }}">
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- Danh mục nổi bật -->
<section class="container py-5">
    <div class="category-box p-4 rounded-3 shadow-sm">
        <h2 class="h4 text-center mb-4 fw-bold">Danh mục nổi bật</h2>
        <div class="d-flex flex-wrap justify-content-center">
            @foreach($categories as $category)
            <div class="category-card text-center">
                <a href="{{ route('frontend.products.category', ['category' => $category->slug]) }}"
                    class="d-block text-decoration-none">
                    <div class="category-img-wrapper">
                        <img src="{{ asset('storage/app/' . $category->image) }}" alt="{{ $category->name }}">
                    </div>
                    <div class="category-card-body">
                        <h5 class="category-title">{{ $category->name }}</h5>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- Sản phẩm Mới -->
<section class="container pt-5 pb-5">
    <div class="card shadow-sm border rounded-4 p-4 bg-light">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h2 class="h4 fw-bold text-dark mb-0">Sản Phẩm Mới</h2>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('frontend.products') }}">
                Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="tns-carousel-container">
            <div class="tns-carousel position-relative">
                <div class="tns-carousel-inner" data-carousel-options='{
                    "nav": false,
                    "controls": false,
                    "autoplay": true,
                    "autoplayTimeout": 4000,
                    "loop": true,
                    "responsive": {
                        "0": { "items": 1 },
                        "360": { "items": 2 },
                        "600": { "items": 3 },
                        "991": { "items": 4 },
                        "1200": { "items": 5 }
                    }
                }'>
                    @foreach($products as $product)
                    @php $firstImage = $product->images->first()?->image_path ?? 'default.jpg'; @endphp
                    <div class="px-2">
                        <div class="card product-card shadow-sm border-0 rounded-3 h-100">
                            <div class="product-img-wrapper bg-white d-flex align-items-center justify-content-center"
                                style="height: 200px; overflow: hidden;">
                                <img src="{{ asset('storage/app/' . $firstImage) }}" alt="{{ $product->name }}"
                                    class="img-fluid" style="max-height: 100%; object-fit: contain;">
                            </div>
                            <div class="card-body text-left p-3">
                                <h6 class="card-title text-left mb-2">{{ $product->name }}</h6>
                                <div class="product-price">
                                    {{ number_format($product->price, 0, ',', '.') }} đ
                                </div>
                            </div>
                            <a href="{{ route('frontend.products.product_detail', ['category' => $product->category->slug, 'product' => $product->slug]) }}"
                                class="stretched-link"></a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Điều khiển trái/phải -->
                <button
                    class="tns-prev position-absolute top-50 start-0 translate-middle-y btn btn-light rounded-circle shadow-sm"
                    style="z-index: 10;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button
                    class="tns-next position-absolute top-50 end-0 translate-middle-y btn btn-light rounded-circle shadow-sm"
                    style="z-index: 10;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Banner tĩnh -->
@php
    $bigSaleBanner = \App\Models\Banner::where('name', 'big-sale')->first();
@endphp


@if($bigSaleBanner)
<section class="container pb-5">
    <div class="rounded-4 overflow-hidden shadow-sm">
        <a href="#">
            <img src="{{ asset('storage/app/' . $bigSaleBanner->thumb) }}"
                 alt="{{ $bigSaleBanner->name }}"
                 class="img-fluid w-100 d-block rounded-4">
        </a>
    </div>
</section>
@endif



<!-- Danh mục Điện thoại -->
<section class="container pt-5 pb-5">
    <div class="card shadow-sm border rounded-4 p-4 bg-light">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h2 class="h4 fw-bold text-dark mb-0">Điện Thoại Bán Chạy</h2>
            <a class="btn btn-outline-danger btn-sm"
                href="{{ route('frontend.products.category', ['category' => 'dien-thoai']) }}">
                Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="tns-carousel-container">
            <div class="tns-carousel position-relative">
                <div class="tns-carousel-inner" data-carousel-options='{
                    "nav": false, 
                    "controls": false, 
                    "autoplay": true, 
                    "autoplayTimeout": 4000, 
                    "loop": true,
                    "responsive": { 
                        "0": { "items": 1 },
                        "360": { "items": 2 },
                        "600": { "items": 3 },
                        "991": { "items": 4 },
                        "1200": { "items": 5 }
                    }
                }'>
                    @foreach($phones as $product)
                        @php
                        $firstImage = $product->images->first()?->image_path ?? 'default.jpg';
                        @endphp
                        <div class="px-2">
                            <div class="card product-card shadow-sm border-0 rounded-3 h-100">
                                <div class="product-img-wrapper bg-white d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden;">
                                    <img src="{{ asset('storage/app/' . $firstImage) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                </div>
                                <div class="card-body text-left p-3">
                                    <h6 class="card-title text-left mb-2">{{ $product->name }}</h6>
                                    <div class="product-price">
                                        {{ number_format($product->price, 0, ',', '.') }} đ
                                    </div>
                                </div>
                                <a href="{{ route('frontend.products.product_detail', ['category' => $product->category->slug, 'product' => $product->slug]) }}" class="stretched-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Điều khiển -->
                <button class="tns-prev position-absolute top-50 start-0 translate-middle-y btn btn-light rounded-circle shadow-sm" style="z-index: 10;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="tns-next position-absolute top-50 end-0 translate-middle-y btn btn-light rounded-circle shadow-sm" style="z-index: 10;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Banner tĩnh -->
@php
$bigSaleBanner = \App\Models\Banner::where('name', 'laptop-sale')->first();
@endphp

@if($bigSaleBanner)
<section class="container pb-5">
    <div class="rounded-4 overflow-hidden shadow-sm">
        <a href="#">
            <img src="{{ asset('storage/app/' . $bigSaleBanner->thumb) }}"
                 alt="{{ $bigSaleBanner->name }}"
                 class="img-fluid w-100 d-block rounded-4">
        </a>
    </div>
</section>
@endif


<!-- Danh mục Laptop -->
<section class="container pt-5 pb-5">
    <div class="card shadow-sm border rounded-4 p-4 bg-light">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h2 class="h4 fw-bold text-dark mb-0">Laptop</h2>
            <a class="btn btn-outline-danger btn-sm"
                href="{{ route('frontend.products.category', ['category' => 'laptop']) }}">
                Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="tns-carousel-container">
            <div class="tns-carousel position-relative">
                <div class="tns-carousel-inner" data-carousel-options='{
                    "nav": false, 
                    "controls": false, 
                    "autoplay": true, 
                    "autoplayTimeout": 4000, 
                    "loop": true,
                    "responsive": { 
                        "0": { "items": 1 },
                        "360": { "items": 2 },
                        "600": { "items": 3 },
                        "991": { "items": 4 },
                        "1200": { "items": 5 }
                    }
                }'>
                    @foreach($laptops as $product)
                        @php
                        $firstImage = $product->images->first()?->image_path ?? 'default.jpg';
                        @endphp
                        <div class="px-2">
                            <div class="card product-card shadow-sm border-0 rounded-3 h-100">
                                <div class="product-img-wrapper bg-white d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden;">
                                    <img src="{{ asset('storage/app/' . $firstImage) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                </div>
                                <div class="card-body text-left p-3">
                                    <h6 class="card-title text-left mb-4">{{ $product->name }}</h6>
                                    <div class="product-price">
                                        {{ number_format($product->price, 0, ',', '.') }} đ
                                    </div>
                                </div>
                                <a href="{{ route('frontend.products.product_detail', ['category' => $product->category->slug, 'product' => $product->slug]) }}" class="stretched-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Điều khiển -->
                <button class="tns-prev position-absolute top-50 start-0 translate-middle-y btn btn-light rounded-circle shadow-sm" style="z-index: 10;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="tns-next position-absolute top-50 end-0 translate-middle-y btn btn-light rounded-circle shadow-sm" style="z-index: 10;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
/* Product Box */
.tns-carousel-inner {
    border-radius: 12px;
    padding: 20px;
    display: flex;
    gap: 30px;
    justify-content: center;
    /* Căn giữa các thẻ sản phẩm */
}

/* Product Card */
.product-card {
 
    border-radius: 20px;
    padding: 15px;
    border: 2px solid #e0e0e0;
    /* Viền mỏng màu xám nhẹ */
    height: 100%;
    /* Đảm bảo các card có chiều cao bằng nhau */
    margin-bottom: 20px;
    /* Khoảng cách giữa các thẻ sản phẩm */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    /* Cân chỉnh nội dung trong thẻ */
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    max-width: 250px;
}

.product-card:hover {
    transform: translateY(-5px);
    /* Dịch chuyển lên trên */
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    /* Tăng bóng đổ */
}

/* Sử dụng img-wrapper để kiểm soát ảnh */
.product-img-wrapper {
    width: 100%;
    height: 250px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    /* Cắt phần ảnh thừa nếu tỷ lệ không khớp */
    margin-bottom: 15px;
}

.product-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    /* Đảm bảo ảnh không bị méo */
    border-radius: 10px;
}

.card-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
    height: 2.6em; /* Chiều cao tương ứng với 2 dòng */

    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}


.card-text {
    font-size: 0.9rem;
    /* Giảm kích thước font */
    font-weight: bold;
    color: #d70018;
    margin-bottom: 0;

}

/* Giá sản phẩm */
.product-price {
    font-size: 1rem;
    font-weight: 600;
    color: #d70018;
    text-align: left;
    margin-top: 10px;
}


/* Khung danh mục */
.category-box {
    background: #fff;
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    max-width: 1000px;
    margin: auto;
    padding: 20px;
}

/* Bố cục danh mục */
.d-flex.flex-wrap {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    /* Căn đều các danh mục */
    gap: 25px;
    /* Khoảng cách giữa các danh mục */
}

/* Ô danh mục có kích thước cố định */
.category-card {
    background: #F8F9FA;
    padding: 15px;
    border-radius: 10px;
    width: 120px;
    /* Giữ các danh mục cùng kích thước */
    height: 140px;
    /* Giữ độ cao đồng đều */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    /* Chia đều không gian giữa hình ảnh và tiêu đề */
    align-items: center;
    transition: all 0.3s ease-in-out;
}

.category-card:hover {
    background: #FFEDEE;
    transform: translateY(-3px);
}

/* Ảnh danh mục - Căn giữa hoàn toàn */
.category-img-wrapper {
    width: 85px;
    height: 85px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    /* Cắt phần dư nếu ảnh không đồng đều */
    margin-bottom: 10px;
    /* Khoảng cách giữa hình ảnh và tiêu đề */

}

.category-img-wrapper img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    /* Giữ đúng tỷ lệ ảnh và căn giữa */
}


/* Tiêu đề danh mục */
.category-title {
    font-size: 12px;
    font-weight: 600;
    color: #333;
    text-align: center;
    margin: 0;
    padding: 0;
    line-height: 1.2;
}

.tns-prev,
.tns-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 20px;
    z-index: 1;
}

.tns-prev {
    left: 0;
}

.tns-next {
    right: 0;
}

.brand-logo {
    width: 100px;
    height: 60px;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.brand-card:hover .brand-logo {
    transform: scale(1.05);
}
</style>
@endsection