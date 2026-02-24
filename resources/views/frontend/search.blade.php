@extends('layouts.frontend')

@section('title', 'Kết quả tìm kiếm: ' . $query)

@section('meta_description', 'Tìm kiếm sản phẩm tại Viettel Store: ' . $query)
@section('meta_keywords', 'viettel store, tìm kiếm, ' . $query)

@section('content')
<div class="container py-5">
    <p class="title-15 mb-4">Kết quả tìm kiếm cho: "{{ $query }}"</p>
    
    @if($products->isEmpty())
        <p class="text-muted">Không tìm thấy sản phẩm nào khớp với "{{ $query }}".</p>
    @else
        <div class="d-flex flex-wrap justify-content-center gap-3">
            @foreach($products as $product)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <a href="{{ route('frontend.products.product_detail', ['category' => $product->category ? $product->category->slug : 'all', 'product' => $product->slug]) }}"
                    class="text-decoration-none text-dark">
                    <div class="card product-card mb-4 shadow-sm h-100">
                        <div class="product-img-wrapper">
                            <img src="{{ $product->images->first() ? asset('/storage/app/' . $product->images->first()->image_path) : asset('images/default.jpg') }}"
                                class="img-fluid rounded" alt="{{ $product->name }}">
                        </div>
                        <div class="card-body text-start d-flex flex-column justify-content-between">
                            <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                            <p class="card-text text-danger fw-bold">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

      <!-- Phân trang -->
      @if($products->lastPage() > 1)
        <nav class="d-flex justify-content-center mt-4" aria-label="Page navigation">
            <ul class="pagination">
                <!-- Nút Prev -->
                <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $products->appends(['query' => $query])->previousPageUrl() }}" aria-label="Previous">
                        <i class="ci-arrow-left"></i>
                    </a>
                </li>

                <!-- Trang đầu -->
                @if($products->currentPage() > 3)
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->appends(['query' => $query])->url(1) }}">1</a>
                    </li>
                    @if($products->currentPage() > 4)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                @endif

                <!-- Các trang gần trang hiện tại -->
                @for($page = max(1, $products->currentPage() - 2); $page <= min($products->lastPage(), $products->currentPage() + 2); $page++)
                    <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $products->appends(['query' => $query])->url($page) }}">{{ $page }}</a>
                    </li>
                @endfor

                <!-- Trang cuối và dấu ... -->
                @if($products->currentPage() < $products->lastPage() - 2)
                    @if($products->currentPage() < $products->lastPage() - 3)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->appends(['query' => $query])->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
                    </li>
                @endif

                <!-- Nút Next -->
                <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link" href="{{ $products->appends(['query' => $query])->nextPageUrl() }}" aria-label="Next">
                        <i class="ci-arrow-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        @endif
    @endif

    <!-- Nút về đầu trang -->
    <a class="btn-scroll-top" href="#top" data-scroll>
        <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
        <i class="btn-scroll-top-icon ci-arrow-up"></i>
    </a>
</div>
@endsection
@section('styles')
    <style>
/* Sản phẩm card */
.product-card {
    background-color: #fff;
    border-radius: 10px;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    border: 1px solid #ddd;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    margin-bottom: 2px;
    /* Khoảng cách giữa các sản phẩm */
    /* Cố định chiều cao của card */
    max-width: 250px;

}


.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.product-img-wrapper {
    width: 100%;
    height: 250px;
    /* Giảm chiều cao ảnh để ô sản phẩm nhỏ gọn */
    overflow: hidden;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.product-img-wrapper img {
    width: 100%;
    /* Cố định chiều rộng */
    height: 100%;
    /* Cố định chiều cao */
    object-fit: contain;
    /* Hoặc dùng cover tùy theo mong muốn */
    display: block;
    /* Tránh khoảng trống không mong muốn */
}

.card-body {
    padding: 20px;
    height: 120px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;

    display: -webkit-box;
    -webkit-line-clamp: 3;
    /* Hiển thị tối đa 3 dòng */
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
/* Phân trang */
.pagination {
    display: flex;
    align-items: center;
    gap: 5px;
}

.page-item .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: #d70018;
    background-color: #fff;
    border: 1px solid #ddd;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.page-item.active .page-link {
    background-color: #d70018;
    color: #fff;
    border-color: #d70018;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}

.page-item.disabled .page-link {
    color: #ccc;
    border-color: #ddd;
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.page-item .page-link:hover:not(.disabled) {
    background-color: #f8d7da;
    border-color: #d70018;
    color: #d70018;
}

.page-item.disabled .page-link:hover {
    background-color: #f8f9fa;
    border-color: #ddd;
}

.page-item .page-link i {
    font-size: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .product-card {
        margin-bottom: 10px;
        /* Giảm khoảng cách giữa các sản phẩm trên màn hình nhỏ */
        height: auto;
        width: 100%;
    }

    .product-img-wrapper {
        height: 200px;
        /* Điều chỉnh lại chiều cao ảnh trên màn hình nhỏ */
    }

    .card-body {
        height: auto;
    }
}
</style>
@endsection