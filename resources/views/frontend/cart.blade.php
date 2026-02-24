@extends('layouts.frontend')
@section('title', 'Hồ sơ khách hàng')
@section('content')
<body class="handheld-toolbar-enabled">
    <main class="page-wrapper">
        <div class="page-title-overlap bg-dark pt-4">
            <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
                <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                            <li class="breadcrumb-item">
                                <a class="text-nowrap" href="{{ route('frontend.home') }}"><i class="ci-home"></i>Trang chủ</a>
                            </li>
                            <li class="breadcrumb-item text-nowrap">
                                <a href="{{ route('frontend.cart') }}">Giỏ hàng</a>
                            </li>
                            <li class="breadcrumb-item text-nowrap active" aria-current="page">Đặt hàng</li>
                        </ol>
                    </nav>
                </div>
                <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
                    <h1 class="h3 text-light mb-0">Giỏ hàng</h1>
                </div>
            </div>
        </div>

        <div class="container pb-5 mb-2 mb-md-4">
            <div class="row">
                <section class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center pt-3 pb-4 pb-sm-5 mt-1">
                        <h2 class="h6 text-light mb-0">Sản phẩm trong giỏ</h2>
                        <a class="btn btn-outline-primary btn-sm ps-2" href="{{ route('frontend.home') }}">
                            <i class="ci-arrow-left me-2"></i>Tiếp tục mua hàng
                        </a>
                    </div>

                    @foreach($cart as $id => $item)
                    
                    <div class="d-sm-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-block d-sm-flex align-items-center text-center text-sm-start">
                            <a class="d-inline-block flex-shrink-0 mx-auto me-sm-4" href="#">
                                <img src="{{ asset('storage/app/' . $item['image']) }}" width="160" />
                            </a>
                            <div class="pt-2">
                            <h3 class="product-title fs-base mb-2">{{ $item['name'] }}</h3>
                                <div class="stext-105 cl3">{{ number_format($item['price'], 0, ',', '.') }}<small>đ</small></div>
                            </div>
                        </div>

                        <div class="pt-2 pt-sm-0 ps-sm-3 mx-auto mx-sm-0 text-center text-sm-start" style="max-width:9rem;">
                            <label class="form-label" for="quantity">Số lượng</label>
                            <form action="{{ route('frontend.cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}" />
                                <input class="form-control" type="number" name="quantity" min="1" value="{{ $item['quantity'] }}" />
                                <button type="submit" class="btn btn-link px-0 text-primary fs-sm">Cập nhật</button>
                            </form>
                            <a class="btn btn-link px-0 text-danger" href="{{ route('frontend.cart.delete', ['row_id' => $id]) }}">
                                <i class="ci-close-circle me-2"></i><span class="fs-sm">Xóa</span>
                            </a>
                        </div>
                    </div>
                    @endforeach

                    <button class="btn btn-outline-accent d-block w-100 mt-4" type="button" onclick="window.location.reload();">
                        <i class="ci-loading fs-base me-2"></i>Cập nhật giỏ hàng
                    </button>
                </section>

                <aside class="col-lg-4 pt-4 pt-lg-0 ps-xl-5 mt-4 mb-4">
                    <div class="bg-white rounded-3 shadow-lg p-4">
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <h2 class="h6 mb-3 pb-1">Tổng tiền</h2>
                            <h3 class="fw-normal">
                                @php
                                    $total = 0;
                                    foreach($cart as $item) {
                                        $total += $item['quantity'] * $item['price'];
                                    }
                                @endphp
                                {{ number_format($total, 0, ',', '.') }}<small>đ</small>
                            </h3>
                        </div>
                        <div class="mb-4">
                            <label class="form-label mb-3" for="order-comments">
                                <span class="badge bg-info fs-xs me-2">Note</span>
                                <span class="fw-medium">Ghi chú bổ sung</span>
                            </label>
                            <textarea class="form-control" rows="9" id="order-comments"></textarea>
                        </div>
                        <a class="btn btn-primary btn-shadow d-block w-100 mt-4" href="{{ route('user.checkout') }}">
                            <i class="ci-card fs-lg me-2"></i>Đặt hàng
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</body>


<a class="btn-scroll-top" href="#top" data-scroll>
    <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
    <i class="btn-scroll-top-icon ci-arrow-up"></i>
</a>

<script src="vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="vendor/simplebar/simplebar.min.js"></script>
<script src="vendor/tiny-slider/tiny-slider.js"></script>
<script src="vendor/smooth-scroll/smooth-scroll.polyfills.min.js"></script>
<script src="vendor/nouislider/nouislider.min.js"></script>
<script src="vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="vendor/shufflejs/shuffle.min.js"></script>
<script src="vendor/lightgallery/lightgallery.min.js"></script>
<script src="vendor/lightgallery/plugins/fullscreen/lg-fullscreen.min.js"></script>
<script src="vendor/lightgallery/plugins/zoom/lg-zoom.min.js"></script>
<script src="vendor/lightgallery/plugins/video/lg-video.min.js"></script>
<script src="vendor/drift-zoom/Drift.min.js"></script>
<script src="js/theme.min.js"></script>
@endsection