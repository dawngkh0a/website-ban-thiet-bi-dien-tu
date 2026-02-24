@section('title', 'Hồ sơ khách hàng')
@section('content')
@include('head')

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
                                <a href="{{ route('frontend.cart') }}">Giỏ hàng</a>
                            </li>
                            <li class="breadcrumb-item text-nowrap active" aria-current="page">Đặt hàng</li>
                        </ol>
                    </nav>
                </div>
                <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
                    <h1 class="h3 text-light mb-0">Đặt hàng</h1>
                </div>
            </div>
        </div>

        <div class="container pb-5 mb-2 mb-md-4">
            <div class="row">
                <section class="col-lg-8">
                    <div class="steps steps-light pt-2 pb-3 mb-5">
                        <a class="step-item active" href="#">
                            <div class="step-progress"><span class="step-count">1</span></div>
                            <div class="step-label"><i class="ci-cart"></i>Giỏ hàng</div>
                        </a>
                        <a class="step-item active current" href="#">
                            <div class="step-progress"><span class="step-count">2</span></div>
                            <div class="step-label"><i class="ci-card"></i>Đặt hàng</div>
                        </a>
                        <a class="step-item" href="#">
                            <div class="step-progress"><span class="step-count">3</span></div>
                            <div class="step-label"><i class="ci-check-circle"></i>Hoàn tất</div>
                        </a>
                    </div>
                    <h2 class="h6 pt-1 pb-3 mb-3 border-bottom">Thông tin giao hàng</h2>
                    <form action="{{ route('user.checkout') }}" method="POST" class="needs-validation" novalidate
                        id="order-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="phone">Điện thoại giao hàng</label>
                            <input class="form-control" type="text" id="phone" name="phone" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="shipping_address">Địa chỉ giao hàng</label>
                            <input class="form-control" type="text" id="shipping_address" name="shipping_address"
                                required />
                        </div>

                        <h6 class="mb-3 py-3 border-bottom">Thông tin xuất hóa đơn</h6>
                        <div id="invoice-info" class="mt-3">
                            <div class="mb-3">
                                <label class="form-label" for="invoice_name">Tên công ty / người nhận hóa đơn</label>
                                <input class="form-control" type="text" id="invoice_name" name="invoice_name" />
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="invoice_address">Địa chỉ hóa đơn</label>
                                <input class="form-control" type="text" id="invoice_address" name="invoice_address" />
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="tax_code">Mã số thuế</label>
                                <input class="form-control" type="text" id="tax_code" name="tax_code" />
                            </div>
                        </div>


                        <input type="submit" id="submit-form" hidden />
                    </form>
                    <!-- Navigation (desktop)-->
                    <div class="d-none d-lg-flex pt-4 mt-3">
                        <div class="w-50 pe-3">
                            <a class="btn btn-secondary d-block w-100" href="#">
                                <i class="ci-arrow-left mt-sm-0 me-1"></i>
                                <span class="d-none d-sm-inline">Quay lại giỏ hàng</span>
                                <span class="d-inline d-sm-none">Quay lại</span>
                            </a>
                        </div>
                        <div class="w-50 ps-2">
                            <label for="submit-form" class="btn btn-primary d-block w-100">
                                <span class="d-none d-sm-inline">Hoàn tất đặt hàng</span>
                                <span class="d-inline d-sm-none">Hoàn tất</span>
                                <i class="ci-arrow-right mt-sm-0 ms-1"></i>
                            </label>
                        </div>
                    </div>
                </section>
                <aside class="col-lg-4 pt-7 pt-lg-0 ps-xl-5">
                    <div class="bg-white rounded-3 shadow-lg p-4 ms-lg-auto">
                        <div class="py-2 px-xl-2">
                            <div class="widget mb-3">
                                <h2 class="widget-title text-center">Sản phẩm đã đặt</h2>
                                @foreach($cart as $id => $item)
                                <div class="border-bottom py-3">
                                    <div class="d-flex flex-column flex-sm-row align-items-center">
                                        <div class="flex-shrink-0 mb-2 mb-sm-0 me-sm-3 text-center">
                                            <a href="#">
                                                <img src="{{ asset('storage/app/' . $item['image']) }}"
                                                    alt="{{ $item['name'] }}" width="100" class="img-fluid rounded" />
                                            </a>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $item['name'] }}</h6>
                                            <div class="text-accent fw-bold mb-2">
                                                {{ number_format($item['price'], 0, ',', '.') }}<small>đ</small>
                                            </div>
                                            <form action="{{ route('frontend.cart.update') }}" method="POST"
                                                class="d-flex align-items-center mb-2">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}" />
                                                <input class="form-control form-control-sm me-2" type="number"
                                                    name="quantity" min="1" value="{{ $item['quantity'] }}"
                                                    style="width: 70px;" />
                                                <button type="submit" class="btn btn-outline-primary btn-sm">Cập
                                                    nhật</button>
                                            </form>
                                            <a class="btn btn-link text-danger p-0"
                                                href="{{ route('frontend.cart.delete', ['row_id' => $id]) }}">
                                                <i class="ci-close-circle me-1"></i> <span class="fs-sm">Xóa</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <ul class="list-unstyled fs-sm pb-2 border-bottom">
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="me-2">Tổng tiền sản phẩm:</span>
                                <span
                                    class="text-end">{{ number_format($total_price, 0, ',', '.') }}<small>đ</small></span>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="me-2">Phí vận chuyển:</span><span class="text-end">—</span>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="me-2">Thuế GTGT:</span><span class="text-end">—</span>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="me-2">Giảm giá:</span><span class="text-end">—</span>
                            </li>
                        </ul>

                        <h3 class="fw-normal text-center my-4">
                            {{ number_format($total_price, 0, ',', '.') }}<small>đ</small>
                        </h3>
                    </div>
                </aside>

            </div>
            <!-- Navigation (mobile)-->
            <div class="row d-lg-none">
                <div class="col-lg-8">
                    <div class="d-flex pt-4 mt-3">
                        <div class="w-50 pe-3">
                            <a class="btn btn-secondary d-block w-100" href="#">
                                <i class="ci-arrow-left mt-sm-0 me-1"></i>
                                <span class="d-none d-sm-inline">Quay lại giỏ hàng</span>
                                <span class="d-inline d-sm-none">Quay lại</span>
                            </a>
                        </div>
                        <div class="w-50 ps-2">
                            <label for="submit-form" class="btn btn-primary d-block w-100">
                                <span class="d-none d-sm-inline">Hoàn tất đặt hàng</span>
                                <span class="d-inline d-sm-none">Hoàn tất</span>
                                <i class="ci-arrow-right mt-sm-0 ms-1"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
    </main>
    include('footer')
    <a class="btn-scroll-top" href="#top" data-scroll>
        <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
        <i class="btn-scroll-top-icon ci-arrow-up"></i>
    </a>
    <script>
    const sameAddressCheckbox = document.getElementById('same-address');
    const shippingPhone = document.getElementById('phone');
    const shippingAddress = document.getElementById('shipping_address');
    const invoiceName = document.getElementById('invoice_name');
    const invoiceAddress = document.getElementById('invoice_address');

    sameAddressCheckbox.addEventListener('change', function() {
        if (this.checked) {
            invoiceName.value = "Người nhận: " + (shippingPhone.value || "");
            invoiceAddress.value = shippingAddress.value;
        } else {
            invoiceName.value = "";
            invoiceAddress.value = "";
        }
    });
    </script>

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