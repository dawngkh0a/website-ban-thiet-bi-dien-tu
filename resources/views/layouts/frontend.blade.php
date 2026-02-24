<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />

    <!-- SEO Meta Tags -->
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/isotope/3.0.6/isotope.pkgd.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#ffffff" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Trang chủ')</title>

    <!-- Favicon and Touch Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/img/apple-touch-icon-vstore.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/img/favicon-32x32-vstore.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/img/favicon-16x16-vstore.png') }}" />

    <!-- CSS -->
    <link rel="stylesheet" media="screen" href="{{ asset('public/vendor/simplebar/simplebar.min.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ asset('public/vendor/tiny-slider/tiny-slider.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ asset('public/vendor/nouislider/nouislider.min.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ asset('public/vendor/drift-zoom/drift-basic.min.css') }}" />
    <link rel="stylesheet" media="screen"
        href="{{ asset('public/vendor/lightgallery/lightgallery-bundle.min.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ asset('public/css/theme.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('styles')


</head>

<body class="handheld-toolbar-enabled">
    <main class="page-wrapper">
        <header class="shadow-sm">
            <div class="navbar-sticky bg-light">
                <div class="navbar navbar-expand-lg navbar-light">
                    <div class="container">
                        <a class="navbar-brand d-none d-sm-block flex-shrink-0" href="{{ route('frontend.home') }}">
                            <img src="{{ asset('public/img/logo-dark-viettel.png') }}" width="142" />
                        </a>
                        <!-- Phần tìm kiếmm -->
                        <div class="input-group d-none d-lg-flex mx-4 position-relative">
                            <input class="form-control rounded-end pe-5" type="text" placeholder="Tìm kiếm"
                                id="searchInput" autocomplete="off" />
                            <i
                                class="ci-search position-absolute top-50 end-0 translate-middle-y text-muted fs-base me-3"></i>

                            <!-- Gợi ý kết quả tìm kiếm -->
                            <ul id="suggestions"
                                class="list-group position-absolute w-100 mt-1 bg-white border rounded shadow-sm"
                                style="z-index: 9999; top: 100%; left: 0; display: none;">
                            </ul>
                        </div>

                        <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarCollapse">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <a class="navbar-tool navbar-stuck-toggler" href="#menu">
                                <span class="navbar-tool-tooltip">Mở rộng menu</span>
                                <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-menu"></i></div>
                            </a>
                            @guest
                            <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="{{ route('user.login') }}">
                                <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-user"></i></div>
                                <div class="navbar-tool-text ms-n3"><small>Xin chào</small> Khách hàng</div>
                            </a>
                            @else
                            <div class="nav-item dropdown ms-3">
                                <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2 d-flex align-items-center"
                                    href="{{ route('user.home')}}" id="userDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="navbar-tool-icon-box bg-secondary">
                                        <i class="navbar-tool-icon ci-user"></i>
                                    </div>
                                    <div class="navbar-tool-text ms-2">
                                        <small class="text-muted">Xin chào</small>
                                        <strong>{{ Auth::user()->name }}</strong>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3"
                                    aria-labelledby="userDropdown">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center"
                                            href="{{ route('user.home') }}">
                                            <i class="ci-user me-2"></i> Tài khoản của tôi
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center"
                                            href="{{ route('user.order') }}">
                                            <i class="ci-bag me-2"></i> Đơn mua
                                        </a>
                                    </li>
                                    <li>
                                        @if(Auth::user() && Auth::user()->role && in_array(Auth::user()->role->name,
                                        ['admin', 'staff']))
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center text-primary"
                                            href="{{ route('admin.home') }}">
                                            <i class="ci-settings me-2"></i> Trang quản lý
                                        </a>
                                    </li>
                                    @endif
                                    <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="dropdown-item d-flex align-items-center text-danger">
                                                <i class="ci-sign-out me-2"></i> Đăng xuất
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>

                            @endguest
                            <div class="navbar-tool ms-3">
                                <a class="navbar-tool-icon-box bg-secondary" href="{{ route('frontend.cart') }}">
                                    <!-- Hiển thị số lượng sản phẩm trong giỏ -->
                                    <span class="navbar-tool-label">{{ $totalQuantity ?? 0 }}</span>
                                    <i class="navbar-tool-icon ci-cart"></i>
                                </a>
                                <a class="navbar-tool-text" href="{{ route('frontend.cart') }}">
                                    <small>Giỏ hàng</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
                    <div class="container">
                        <div class="collapse navbar-collapse" id="navbarCollapse">
                            <div class="input-group d-lg-none my-3">
                                <i
                                    class="ci-search position-absolute top-50 start-0 translate-middle-y text-muted fs-base ms-3"></i>
                                <input class="form-control rounded-start" type="text" placeholder="Tìm kiếm" />
                            </div>
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link ps-lg-0" href="{{ route('frontend.home') }}">
                                        <i class="fa-solid fa-house"></i>Trang chủ
                                    </a>
                                </li>
                                @foreach($categories as $category)
                                <li class="nav-item dropdown">
                                    <!-- Link danh mục -->
                                    <a class="nav-link"
                                        href="{{ route('frontend.products.category', ['category' => $category->slug]) }}">
                                        <i class="{{ $category->icon }}"></i> {{ $category->name }}
                                    </a>
                                    <!-- Nếu có brand thì hiển thị dropdown -->
                                    @if(!empty($brandsByCategory[$category->slug]) &&
                                    count($brandsByCategory[$category->slug]) > 0)
                                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown"></a>
                                    <ul class="dropdown-menu">
                                        <li class="dropdown-header"><i class="fa-solid fa-industry"></i> Chọn theo hãng
                                        </li>
                                        @foreach($brandsByCategory[$category->slug] as $brand)
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('frontend.products.category.brand', ['category' => $category->slug, 'brand' => $brand->slug]) }}">
                                                {{ $brand->name }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <footer class="footer bg-dark">
        <div class="pt-5 bg-darker">
            <div class="container">
                <div class="row pb-2">
                    <div class="col-md-6 text-center text-md-start mb-4">
                        <div class="text-nowrap mb-4">
                            <a class="d-inline-block align-middle mt-n1 me-3" href="#"><img class="d-block"
                                    src="{{ asset('public/img/footer-logo-light-viettel.png') }}" width="117" /></a>
                        </div>
                        <div class="widget widget-links widget-light">
                            <ul class="widget-list d-flex flex-wrap justify-content-center justify-content-md-start">
                                <li class="widget-list-item me-4"><a class="widget-list-link"
                                        href="{{ route('frontend.home') }}">Trang chủ</a></li>
                                <li class="widget-list-item me-4"><a class="widget-list-link"
                                        href="{{ route('frontend.products') }}">Sản phẩm</a></li>
                                <li class="widget-list-item me-4"><a class="widget-list-link" href="#">Tin tức</a></li>
                                <li class="widget-list-item me-4"><a class="widget-list-link" href="#">Tuyển dụng</a>
                                </li>
                                <li class="widget-list-item me-4"><a class="widget-list-link" href="#">Liên hệ</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 text-center text-md-end mb-4">
                        <div class="mb-3">
                            <a class="btn-social bs-light bs-twitter ms-2 mb-2" href="#"><i class="ci-twitter"></i></a>
                            <a class="btn-social bs-light bs-facebook ms-2 mb-2" href="#"><i
                                    class="ci-facebook"></i></a>
                            <a class="btn-social bs-light bs-instagram ms-2 mb-2" href="#"><i
                                    class="ci-instagram"></i></a>
                            <a class="btn-social bs-light bs-pinterest ms-2 mb-2" href="#"><i
                                    class="ci-pinterest"></i></a>
                            <a class="btn-social bs-light bs-youtube ms-2 mb-2" href="#"><i class="ci-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="pb-4 fs-xs text-light opacity-50 text-center text-md-start">Bản quyền © 2023 bởi
                    {{ config('app.name', 'Laravel') }}.</div>
            </div>
        </div>
    </footer>

    <a class="btn-scroll-top" href="#top" data-scroll>
        <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
        <i class="btn-scroll-top-icon ci-arrow-up"></i>
    </a>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const suggestionsBox = document.getElementById('suggestions');

        searchInput.addEventListener('input', function() {
            const keyword = this.value.trim();
            if (keyword.length > 1) {
                suggestionsBox.innerHTML = '<li class="list-group-item">Đang tải...</li>';
                fetch(`/vstore/search-suggestions?query=${encodeURIComponent(keyword)}`)
                    .then(res => res.json())
                    .then(data => {
                        console.log('Dữ liệu từ API:', data); // Ghi log để debug
                        suggestionsBox.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(item => {
                                const li = document.createElement('li');
                                li.className =
                                    'list-group-item list-group-item-action d-flex align-items-center';
                                if (item.image) {
                                    const img = document.createElement('img');
                                    img.src = item.image;
                                    img.style.width = '50px';
                                    img.style.marginRight = '10px';
                                    img.alt = item.name;
                                    img.onerror = () => {
                                        img.src = 'https://via.placeholder.com/50';
                                    };
                                    li.appendChild(img);
                                }
                                const text = document.createElement('div');
                                text.innerHTML = `<strong>${item.name}</strong>`;
                                li.appendChild(text);
                                li.addEventListener('click', () => {
                                    if (item.category && item.slug) {
                                        window.location.href =
                                            `/vstore/products/${item.category}/${item.slug}`;
                                    } else {
                                        console.error('Dữ liệu gợi ý không hợp lệ:',
                                            item);
                                        alert('Không thể truy cập sản phẩm này.');
                                    }
                                });
                                suggestionsBox.appendChild(li);
                            });
                            suggestionsBox.style.display = 'block';
                        } else {
                            suggestionsBox.innerHTML =
                                '<li class="list-group-item">Không tìm thấy sản phẩm</li>';
                            suggestionsBox.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.error('Lỗi tìm kiếm:', error);
                        suggestionsBox.innerHTML = '<li class="list-group-item">Lỗi tải gợi ý</li>';
                        suggestionsBox.style.display = 'block';
                    });
            } else {
                suggestionsBox.style.display = 'none';
            }
        });

        searchInput.addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const keyword = this.value.trim();
                if (keyword) {
                    window.location.href = `/vstore/search?query=${encodeURIComponent(keyword)}`;
                }
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                setTimeout(() => {
                    suggestionsBox.style.display = 'none';
                }, 100);
            }
        });
    });
    </script>


    <script src="{{ asset('public/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/vendor/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('public/vendor/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ asset('public/vendor/smooth-scroll/smooth-scroll.polyfills.min.js') }}"></script>
    <script src="{{ asset('public/vendor/nouislider/nouislider.min.js') }}"></script>
    <script src="{{ asset('public/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('public/vendor/shufflejs/shuffle.min.js') }}"></script>
    <script src="{{ asset('public/vendor/lightgallery/lightgallery.min.js') }}"></script>
    <script src="{{ asset('public/vendor/lightgallery/plugins/fullscreen/lg-fullscreen.min.js') }}"></script>
    <script src="{{ asset('public/vendor/lightgallery/plugins/zoom/lg-zoom.min.js') }}"></script>
    <script src="{{ asset('public/vendor/lightgallery/plugins/video/lg-video.min.js') }}"></script>
    <script src="{{ asset('public/vendor/drift-zoom/Drift.min.js') }}"></script>
    <script src="{{ asset('public/js/theme.min.js') }}"></script>