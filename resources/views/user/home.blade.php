@extends('layouts.frontend')
@section('title', 'Hồ sơ khách hàng')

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
                    <h1 class="h3 text-light mb-0">Hồ sơ của tôi</h1>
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
                    <h6 class="fs-base text-light mb-0">Cập nhật chi tiết hồ sơ của bạn:</h6>

                    @if(session('warning'))
                    <div class="alert alert-danger fs-base">
                        <i class="ci-close-circle me-2"></i>{{ session('warning') }}
                    </div>
                    @endif
                    @if(session('success'))
                    <div class="alert alert-success fs-base">
                        <i class="ci-check-circle me-2"></i>{{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('user.profile') }}" method="post" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf
                        <div class="bg-secondary rounded-3 p-4 mb-4">
                            <div class="d-flex align-items-center">
                                <!-- Ảnh xem trước -->
                                <div class="me-3 position-relative">
                                    <img id="avatar-preview"
                                        src="{{ $user->avatar ? asset('storage/app/public' . $user->avatar) : asset('img/avatar.jpg') }}"
                                        alt="Avatar Preview" class="rounded-circle"
                                        style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #ddd;">
                                    <div id="avatar-loading"
                                        class="position-absolute top-50 start-50 translate-middle d-none">
                                        <div class="spinner-border text-danger" style="width: 2rem; height: 2rem;"
                                            role="status">
                                            <span class="visually-hidden">Đang tải...</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Input file và nút chọn ảnh -->
                                <div class="ps-3">
                                    <label class="btn btn-light btn-shadow btn-sm mb-2" for="avatar-input">
                                        <i class="ci-loading me-2"></i>Đổi ảnh đại diện
                                        <input type="file" id="avatar-input" name="avatar" class="d-none"
                                            accept="image/jpeg,image/png">
                                    </label>
                                    <div class="p mb-0 fs-ms text-muted">Tải lên hình ảnh JPG, GIF hoặc PNG. Yêu cầu
                                        kích thước 300x300.</div>
                                    @error('avatar')
                                    <div class="text-danger fs-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row gx-4 gy-3">
                            <!-- Họ và tên -->
                            <div class="col-sm-6">
                                <label class="form-label" for="name">Họ và tên</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                    name="name" value="{{ old('name', $user->name) }}" required />
                                @error('name')
                                <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Địa chỉ email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ $user->email }}" readonly />
                            </div>

                            <!-- Mật khẩu mới -->
                            <div class="col-12">
                                <label class="form-label" for="password">Mật khẩu mới</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Bỏ trống nếu muốn giữ nguyên mật khẩu cũ." />
                            </div>

                            <!-- Xác nhận mật khẩu -->
                            <div class="col-12">
                                <label class="form-label" for="password-confirm">Xác nhận mật khẩu mới</label>
                                <input type="password" class="form-control" id="password-confirm"
                                    name="password_confirmation" />
                            </div>

                            <!-- Nút Lưu -->
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
<script>
        document.getElementById('avatar-input').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const loading = document.getElementById('avatar-loading');
        loading.classList.remove('d-none');
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
            loading.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
@endsection