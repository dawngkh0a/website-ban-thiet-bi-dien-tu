@extends('layouts.frontend')
@section('title', 'Đơn hàng')
@section('content')

<body class="handheld-toolbar-enabled">
    <main class="page-wrapper">
        <div class="page-title-overlap bg-dark pt-4">
            <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
                <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
                    <nav aria-label="breadcrumb">
                        <ol
                            class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                            <li class="breadcrumb-item">
                                <a class="text-nowrap" href="{{ route('frontend.home') }}"><i class="ci-home"></i>Trang
                                    chủ</a>
                            </li>
                            <li class="breadcrumb-item text-nowrap">
                                <a href="{{ route('user.home') }}">Khách hàng</a>
                            </li>
                            <li class="breadcrumb-item text-nowrap active" aria-current="page">Lịch sử mua hàng</li>
                        </ol>
                    </nav>
                </div>
                <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
                    <h1 class="h3 text-light mb-0">Đơn hàng của tôi</h1>
                </div>
            </div>
        </div>

        <div class="container pb-5 mb-2 mb-md-4">
            <div class="row">
                <aside class="col-lg-4 pt-4 pt-lg-0 pe-xl-5">
                    <div class="bg-white rounded-3 shadow-lg pt-1 mb-5 mb-lg-0">
                        <div class="d-md-flex justify-content-between align-items-center text-center text-md-start p-4">
                            <div class="d-md-flex align-items-center">
                                <div class="img-thumbnail rounded-circle position-relative flex-shrink-0 mx-auto mb-2 mx-md-0 mb-md-0"
                                    style="width:6.375rem;">
                                    <img class="rounded-circle"
                                        src="{{ $user->avatar ? url('storage/app/public/' . $user->avatar) : asset('img/avatar.jpg') }}" />
                                </div>
                                <div class="ps-md-3">
                                    <h3 class="fs-base mb-0">{{ $user->name }}</h3>
                                    <span class="text-accent fs-sm">{{ $user->email }}</span>
                                </div>
                            </div>
                            <a class="btn btn-primary d-lg-none mb-2 mt-3 mt-md-0" href="#account-menu"
                                data-bs-toggle="collapse" aria-expanded="false">
                                <i class="ci-menu me-2"></i>Hồ sơ khách hàng
                            </a>
                        </div>
                        <div class="d-lg-block collapse" id="account-menu">
                            <div class="bg-secondary px-4 py-3">
                                <h3 class="fs-sm mb-0 text-muted">Quản lý</h3>
                            </div>
                            <ul class="list-unstyled mb-0">
                                @if($user->orders && $user->orders->count() > 0)
                                <li class="border-bottom mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3"
                                        href="{{ route('user.order') }}">
                                        <i class="ci-bag opacity-60 me-2"></i>Đơn hàng<span
                                            class="fs-sm text-muted ms-auto">{{ $user->orders->count() }}</span>
                                    </a>
                                </li>
                                @else
                                <li class="border-bottom mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3" href="#">
                                        <i class="ci-bag opacity-60 me-2"></i>Đơn hàng<span
                                            class="fs-sm text-muted ms-auto">0</span>
                                    </a>
                                </li>
                                @endif
                                <li class="border-bottom mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3" href="#">
                                        <i class="ci-heart opacity-60 me-2"></i>Sản phẩm yêu thích<span
                                            class="fs-sm text-muted ms-auto">3</span>
                                    </a>
                                </li>
                                <li class="mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3" href="#">
                                        <i class="ci-star opacity-60 me-2"></i>Đánh giá sản phẩm<span
                                            class="fs-sm text-muted ms-auto">1</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="bg-secondary px-4 py-3">
                                <h3 class="fs-sm mb-0 text-muted">Thiết lập tài khoản</h3>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="border-bottom mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3"
                                        href="{{ route('user.home') }}">
                                        <i class="ci-user opacity-60 me-2"></i>Hồ sơ cá nhân
                                    </a>
                                </li>
                                <li class="border-bottom mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3" href="#">
                                        <i class="ci-location opacity-60 me-2"></i>Sổ địa chỉ
                                    </a>
                                </li>
                                <li class="mb-0">
                                    <a class="nav-link-style d-flex align-items-center px-4 py-3" href="#">
                                        <i class="ci-card opacity-60 me-2"></i>Phương thức thanh toán
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </aside>
                <section class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
                        <div class="d-flex align-items-center bg-white shadow-sm rounded-3 ">
                            <ul class="nav nav-tabs mb-3" id="orderTabs">
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == '' ? 'active' : '' }}"
                                        href="{{ route('user.order') }}">Tất cả</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'pending']) }}">Chờ xác nhận</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'processing' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'processing']) }}">Đang xử lý</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'shipping' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'shipping']) }}">Đang vận chuyển</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'delivered' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'delivered']) }}">Hoàn thành</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'cancelled' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'cancelled']) }}">Đã hủy</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request('status') == 'refunded' ? 'active' : '' }}"
                                        href="{{ route('user.order', ['status' => 'refunded']) }}">Trả hàng/Hoàn
                                        tiền</a>
                                </li>
                            </ul>


                            </select>
                        </div>
                    </div>
                    <div class="table-responsive fs-md mb-4">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Mã đơn</th>
                                    <th style="width: 25%;">Ngày đặt hàng</th>
                                    <th style="width: 30%;">Trạng thái</th>
                                    <th style="width: 30%; text-align: right;">Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($orders && $orders->count() > 0)
                                @foreach ($orders as $order)
                                <tr data-bs-toggle="modal" data-bs-target="#OrderDetailLabel_{{ $order->id }}"
                                    style="cursor: pointer;">
                                    <td class="py-3">{{ $order->id }}</td>
                                    <td class="py-3">{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td class="py-3">
                                        <span class="badge bg-info m-0">
                                            {{ optional($order->orderStatus)->name }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end">
                                        {{ number_format($order->total_price, 0, ',', '.') }}<small>đ</small>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <!-- Phân trang -->
                    @if($orders && $orders->lastPage() > 1)
                    <nav class="d-flex justify-content-center mt-4" aria-label="Page navigation">
                        <ul class="pagination">
                            <!-- Nút Prev -->
                            <li class="page-item {{ $orders->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link"
                                    href="{{ $orders->appends(['status' => request('status')])->previousPageUrl() }}"
                                    aria-label="Previous">
                                    <i class="ci-arrow-left"></i>
                                </a>
                            </li>
                            <!-- Trang đầu -->
                            @if($orders->currentPage() > 3)
                            <li class="page-item">
                                <a class="page-link"
                                    href="{{ $orders->appends(['status' => request('status')])->url(1) }}">1</a>
                            </li>
                            @if($orders->currentPage() > 4)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                            @endif
                            @endif
                            <!-- Các trang gần trang hiện tại -->
                            @for($page = max(1, $orders->currentPage() - 2); $page <= min($orders->lastPage(),
                                $orders->currentPage() + 2); $page++)
                                <li class="page-item {{ $page == $orders->currentPage() ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="{{ $orders->appends(['status' => request('status')])->url($page) }}">{{ $page }}</a>
                                </li>
                                @endfor
                                <!-- Trang cuối và dấu ... -->
                                @if($orders->currentPage() < $orders->lastPage() - 2)
                                    @if($orders->currentPage() < $orders->lastPage() - 3)
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $orders->appends(['status' => request('status')])->url($orders->lastPage()) }}">{{ $orders->lastPage() }}</a>
                                        </li>
                                        @endif
                                        <!-- Nút Next -->
                                        <li class="page-item {{ $orders->hasMorePages() ? '' : 'disabled' }}">
                                            <a class="page-link"
                                                href="{{ $orders->appends(['status' => request('status')])->nextPageUrl() }}"
                                                aria-label="Next">
                                                <i class="ci-arrow-right"></i>
                                            </a>
                                        </li>
                        </ul>
                    </nav>
                    @endif
                </section>
            </div>
        </div>

        @foreach ($orders ?? [] as $order)
        <div class="modal fade" id="OrderDetailLabel_{{ $order->id }}" tabindex="-1"
            aria-labelledby="OrderDetailLabel_{{ $order->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Chi tiết đơn hàng - {{ $order->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        @foreach ($order->orderDetails ?? [] as $details)
                        <div class="row mb-3 pb-3 border-bottom align-items-center">
                            {{-- Cột 1: Hình ảnh + Tên sản phẩm + Giá --}}
                            <div class="col-md-6 d-flex">
                                <a class="flex-shrink-0" href="#" style="width: 6rem;">
                                    <img src="{{ asset('storage/app/' . optional($details->product->images->first())->image_path) }}"
                                        alt="Product" class="img-fluid">
                                </a>
                                <div class="ps-3">
                                    <div class="product-title fs-base mb-2">
                                        <strong>{{ optional($details->product)->name }}</strong>
                                    </div>
                                    <span>{{ number_format($details->price, 0, ',', '.') }}<small>đ</small></span>
                                </div>
                            </div>

                            {{-- Cột 2: Số lượng --}}
                            <div class="col-md-3 text-center">
                                <div class="text-muted mb-1">Số lượng</div>
                                <span>{{ $details->quantity }}</span>
                            </div>

                            {{-- Cột 3: Thành tiền --}}
                            <div class="col-md-3 text-center">
                                <div class="text-muted mb-1">Thành tiền</div>
                                <span>{{ number_format($details->quantity * $details->price, 0, ',', '.') }}<small>đ</small></span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
        @endforeach

    </main>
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
</body>
@endsection