    @extends('layouts.frontend')
    @section('title', 'Sản phẩm')
    @section('content')

    <body class="handheld-toolbar-enabled">
        <main class="page-wrapper">
            <div class="container pt-2 pb-3 pt-lg-3 pb-lg-4">
                <div class="d-lg-flex justify-content-between pb-3">
                    <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
                        <nav aria-label="breadcrumb">
                            <ol
                                class="breadcrumb breadcrumb-dark flex-lg-nowrap justify-content-center justify-content-lg-start">
                                <li class="breadcrumb-item">
                                    <a class="text-nowrap" href="{{ route('frontend.home') }}"><i class="ci-home"></i>
                                        Trang chủ</a>
                                </li>
                                @if(isset($category) && $category instanceof \App\Models\Category)
                                <li class="breadcrumb-item">
                                    <a class="text-nowrap"
                                        href="{{ route('frontend.products.category', ['category' => $category->slug]) }}">
                                        <i class="ci-"></i> {{ $category->name }}</a>
                                </li>
                                @endif


                                @if(isset($brand))
                                <li class="breadcrumb-item">
                                    <a class="text-nowrap"
                                        href="{{ route('frontend.products.category.brand', ['category' => $category->slug, 'brand' => $brand->slug]) }}">
                                        <i class="ci-"></i> {{ $brand->name }}</a>
                                </li>
                                @endif
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="box-wrapper p-4 bg-white rounded shadow-sm mb-4 ">

                    @if($products->count() > 0)
                    <h5 class="mb-3 text fw-bold">
                        {{ $currentCategory ?? 'Tất cả sản phẩm' }}
                    </h5>

                    @if(isset($brands) && $brands->count() > 0)
                    <div class="mb-3">
                        <p class="title-15">Hãng sản xuất</p>
                        <div class="d-flex flex-wrap justify-content-left gap-3">
                            @foreach($brands as $brand)
                            @php
                            $isActive = request('brand') === $brand->slug;
                            $query = ['brand' => $brand->slug];
                            if (request('sort')) $query['sort'] = request('sort');
                            @endphp

                            @if(isset($category))
                            <a href="{{ route('frontend.products.category.brand', array_merge(['category' => $category->slug], $query)) }}"
                                class="brand-card {{ $isActive ? 'active' : '' }}">
                                <img src="{{ asset('storage/app/' . $brand->image ) }}" alt="{{ $brand->name }}">
                            </a>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="mb-4">
                        <p class="title-15 ">Sắp xếp theo</p>
                        <div class="d-flex flex-wrap justify-content-left gap-2">

                            @php
                            $currentSort = request('sort');
                            $query = [];
                            if (request('brand')) $query['brand'] = request('brand');
                            @endphp

                            <a href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), $query)) }}"
                                class="sort-box {{ $currentSort == '' ? 'active' : '' }}">
                                Mặc định
                            </a>

                            <a href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), $query + ['sort' => 'latest'])) }}"
                                class="sort-box {{ $currentSort == 'latest' ? 'active' : '' }}">
                                Mới nhất
                            </a>

                            <a href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), $query + ['sort' => 'price_asc'])) }}"
                                class="sort-box {{ $currentSort == 'price_asc' ? 'active' : '' }}">
                                Giá tăng dần
                            </a>

                            <a href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), $query + ['sort' => 'price_desc'])) }}"
                                class="sort-box {{ $currentSort == 'price_desc' ? 'active' : '' }}">
                                Giá giảm dần
                            </a>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        @foreach($products as $product)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <a href="{{ route('frontend.products.product_detail', ['category' => $product->category->slug, 'product' => $product->slug]) }}"
                                class="text-decoration-none text-dark">
                                <div class="card product-card mb-4 shadow-sm h-100">
                                    @php
                                    $firstImage = $product->product_images ? $product->product_images : 'default.jpg';
                                    @endphp
                                    <div class="product-img-wrapper">
                                        <img src="{{ asset('/storage/app/' . ($product->images->first()->image_path ?? 'default.jpg')) }}"
                                            class="img-fluid rounded" alt="{{ $product->name }}">
                                    </div>
                                    <div class="card-body text-start d-flex flex-column justify-content-between">
                                        <h5 class="card-title fw-bold">
                                            {{ $product->name }}
                                        </h5>
                                        <p class="card-text text-danger fw-bold">
                                            {{ number_format($product->price, 0, ',', '.') }} đ
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>
                        @endforeach

                    </div>
                    @else
                    <p class="text-center">Không có sản phẩm nào trong danh mục này.</p>
                    @endif

                </div> <!-- end box-wrapper -->

                @php
                $currentSort = request('sort');
                $query = [];
                if (request('brand')) $query['brand'] = request('brand');
                if (request('sort')) $query['sort'] = request('sort');
                @endphp
                <!-- Phân trang -->
                @if($products->lastPage() > 1)
                <nav class="d-flex justify-content-center mt-4" aria-label="Page navigation">
                    <ul class="pagination">
                        <!-- Nút Prev -->
                        <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $products->appends($query)->previousPageUrl() }}"
                                aria-label="Previous">
                                <i class="ci-arrow-left"></i>
                            </a>
                        </li>

                        <!-- Trang đầu -->
                        @if($products->currentPage() > 3)
                        <li class="page-item">
                            <a class="page-link" href="{{ $products->appends($query)->url(1) }}">1</a>
                        </li>
                        @if($products->currentPage() > 4)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                        @endif
                        @endif

                        <!-- Các trang gần trang hiện tại -->
                        @for($page = max(1, $products->currentPage() - 2); $page <= min($products->lastPage(),
                            $products->currentPage() + 2); $page++)
                            <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $products->appends($query)->url($page) }}">{{ $page }}</a>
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
                                        <a class="page-link"
                                            href="{{ $products->appends($query)->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
                                    </li>
                                    @endif

                                    <!-- Nút Next -->
                                    <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $products->appends($query)->nextPageUrl() }}"
                                            aria-label="Next">
                                            <i class="ci-arrow-right"></i>
                                        </a>
                                    </li>
                    </ul>
                </nav>
                @endif

                <!-- Nút về đầu trang -->
                <a class="btn-scroll-top" href="#top" data-scroll>
                    <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
                    <i class="btn-scroll-top-icon ci-arrow-up"></i>
                </a>
                <script src="vendor/bootstrap/bootstrap.bundle.min.js"></script>

    </body>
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

.brand-card {
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    transition: transform 0.3s ease-in-out;
    width: 120px;
    height: 60px;
}

.brand-card.active {
    border-radius: 8px;
    padding: 4px;
    box-shadow: inset 0 0 0 2px #ccc;
    /* nhẹ nhàng hơn viền đỏ */
}


.brand-card img {
    max-width: 100%;
    max-height: 100%;
}

.brand-card:hover {
    transform: scale(1.1);
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}

.box-wrapper {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.sort-box {
    display: inline-block;
    padding: 6px 12px;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 20px;
    text-decoration: none;
    color: #333;
    font-size: 14px;
    transition: all 0.2s ease;
}

.sort-box:hover {
    background-color: #ffe6e6;
    /* Màu đỏ nhạt khi hover */
    border-color: #D70000;
    /* Màu đỏ Viettel */
    color: #D70000;
}

.sort-box.active {
    background-color: #D70000;
    /* Màu đỏ Viettel */
    color: white;
    border-color: #D70000;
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
    </style>
    @endsection