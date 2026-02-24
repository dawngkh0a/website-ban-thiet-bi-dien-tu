@extends('layouts.frontend')
@section('title', $product->name)
@section('content')

<div class="container mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.home') }}">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.products.category', ['category' => $product->category->slug]) }}">
                    {{ $category->name }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">

        @php
        $fullStars = floor($averageRating);
        $halfStar = ($averageRating - $fullStars) >= 0.5 ? true : false;
        @endphp

        <div class="text-warning">
            @for ($i = 1; $i <= $fullStars; $i++) <i class="fa fa-star"></i>
                @endfor

                @if($halfStar)
                <i class="fa fa-star-half-alt"></i>
                @endif

                @for ($i = $fullStars + $halfStar; $i < 5; $i++) <i class="fa fa-star text-muted"></i>
                    @endfor

                    <span class="text-dark">({{ number_format($averageRating, 1) }}/5 - {{ $product->reviews->count() }}
                        đánh giá)</span>
        </div>
        <!-- Hình ảnh sản phẩm -->
        <div class="col-md-6">
            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($product->images as $key => $image)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/app/' . $image->image_path) }}"
                            class="d-block w-100 product-main-image" alt="{{ $product->name }}">
                    </div>
                    @endforeach
                </div>
                <!-- Nút điều hướng -->
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
            <!-- Chính sách bảo hành (nằm ngang) -->
            <div class="bg-light rounded p-3 mt-4">
                <div class="policy-info d-flex justify-content-between text-center px-2">
                    <div class="flex-fill">
                        <i class="fas fa-shield-alt text-success fs-4 mb-1"></i>
                        <div class="small">Bảo hành 12 tháng</div>
                    </div>
                    <div class="flex-fill">
                        <i class="fas fa-truck text-primary fs-4 mb-1"></i>
                        <div class="small">Giao nhanh 2 giờ</div>
                    </div>
                    <div class="flex-fill">
                        <i class="fas fa-credit-card text-warning fs-4 mb-1"></i>
                        <div class="small">Trả góp 0%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-6">
            <h4 class="product-title mb-3">{{ $product->name }}</h4>
            <h5 class="text-danger fw-bold mb-3">{{ number_format($product->price, 0, ',', '.') }} đ</h5>

            <p class="text-muted small">{{ $product->description }}</p>

            <div class="mb-3">
                <strong>Tình trạng:</strong>
                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $product->stock > 0 ? 'Còn hàng' : 'Hết hàng' }}
                </span>
            </div>

            <!-- Nút thêm vào giỏ hàng -->
            <form action="{{ route('frontend.cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="input-group mb-3" style="max-width: 130px;">
                    <input type="number" name="quantity" class="form-control text-center" value="1" min="1"
                        max="{{ $product->stock }}">
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-cart-plus me-1"></i> Thêm vào giỏ hàng
                </button>
            </form>
        </div>

        <hr>
        <div class="card mt-5 mb-4">
            <div class="card-header">
                <h5 class="mb-0">Đánh giá sản phẩm</h5>
            </div>
            <div class="card-body">
                {{-- Danh sách đánh giá --}}
                @if ($reviews->isEmpty())
                <p>Chưa có đánh giá nào.</p>
                @else
                @foreach ($reviews as $review)
                <div class="border p-3 mb-2 rounded">
                    <strong>{{ $review->user->name ?? 'Khách hàng' }}</strong>
                    <span class="text-warning">
                        @for ($i = 1; $i <= 5; $i++) <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                            @endfor
                    </span>
                    <p class="mb-0">{{ $review->comment }}</p>
                    <small class="text-muted">
                        {{ $review->created_at->format('d/m/Y H:i') }} ({{ $review->created_at->diffForHumans() }})
                    </small>
                </div>
                @endforeach
                @endif

                {{-- Form gửi đánh giá --}}
                <div class="mt-4 pt-3 border-top">
                    <h6>Gửi đánh giá của bạn</h6>

                    @auth
                    <form action="{{ route('frontend.products.reviews.store', [
                    'category' => $product->category->slug,
                    'product' => $product->slug
                ]) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Chấm điểm:</label><br>
                            <div class="rating-stars text-muted">
                                @for ($i = 1; $i <= 5; $i++) <i class="fa fa-star" data-value="{{ $i }}"></i>
                                    @endfor
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="5">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nhận xét (tuỳ chọn):</label>
                            <textarea name="comment" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Gửi</button>
                    </form>
                    @else
                    <div class="alert alert-info mt-3">
                        <a href="{{ route('login') }}">Đăng nhập</a> để gửi đánh giá sản phẩm.
                    </div>
                    @endauth
                </div>
            </div>
        </div>


        <div class="mb-4">
            <div class="related-products-wrapper p-3 border rounded shadow-sm bg-white">
                @if($relatedProducts && $relatedProducts->isNotEmpty())
                <h4 class="fw-bold mb-4">Sản phẩm liên quan</h4>
                <div class="row">
                    @foreach($relatedProducts as $related)
                    <div class="col-md-3">
                        <a href="{{ route('frontend.products.product_detail', [
                            'category' => $related->category->slug,
                            'product' => $related->slug
                        ]) }}" class="text-decoration-none text-dark">
                            <div class="card mb-4 product-card h-100">
                                @php
                                $firstImage = $related->images->first();
                                @endphp
                                <div class="product-image-wrapper"
                                    style="height: 300px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #f9f9f9;">
                                    <img src="{{ asset('storage/app/' . ($firstImage->image_path ?? 'default.jpg')) }}"
                                        class="card-img-top img-fluid" alt="{{ $related->name }}"
                                        style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                </div>

                                <div class="card-body text-start">
                                    <h6 class="mb-4 card-title fw-bold">{{ $related->name }}</h6>
                                    <p class="card-text text-danger fw-bold">
                                        {{ number_format($related->price, 0, ',', '.') }} đ
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted">Không có sản phẩm liên quan.</p>
                @endif
            </div>
        </div>


        <script>
        function setActiveSlide(index) {
            let carousel = new bootstrap.Carousel(document.getElementById('productCarousel'));
            carousel.to(index);
        }

        // Tự động cập nhật ảnh khi nhấp vào ảnh thu nhỏ
        document.querySelectorAll('.thumbnail-image').forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => {
                setActiveSlide(index);
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.rating-stars i');
            const ratingInput = document.getElementById('ratingInput');

            let currentRating = parseInt(ratingInput.value);

            function highlightStars(rating) {
                stars.forEach((star, index) => {
                    star.classList.remove('text-warning');
                    star.classList.add('text-muted');
                    if (index < rating) {
                        star.classList.remove('text-muted');
                        star.classList.add('text-warning');
                    }
                });
            }

            highlightStars(currentRating);

            stars.forEach(star => {
                star.addEventListener('mouseover', () => {
                    highlightStars(parseInt(star.dataset.value));
                });

                star.addEventListener('click', () => {
                    currentRating = parseInt(star.dataset.value);
                    ratingInput.value = currentRating;
                    highlightStars(currentRating);
                });

                star.addEventListener('mouseout', () => {
                    highlightStars(currentRating);
                });
            });
        });
        </script>


        @endsection

        @section('style')
        <style>
        /* ========== Ảnh sản phẩm chính ========== */
        .product-main-image {
            border-radius: 10px;
            max-height: 500px;
            width: 100%;
            object-fit: cover;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        /* ========== Card sản phẩm liên quan ========== */
        .product-card {
            height: 100%;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s;
            border-radius: 10px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        /* Khung ảnh sản phẩm */
        .product-image-wrapper {
            height: 200px;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease-in-out;
        }

        /* Ảnh bên trong card */
        .product-image-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        /* Zoom ảnh khi hover */
        .product-card:hover .product-image-wrapper img {
            transform: scale(1.05);
        }

        .rating-stars {
            font-size: 1.8rem;
            display: inline-block;
        }

        .rating-stars i {
            cursor: pointer;
            transition: color 0.2s ease;
            margin-right: 4px;
            color: #ccc;
        }

        .rating-stars i.active {
            color: #ffc107;
        }
        </style>
        @endsection