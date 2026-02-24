<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Trang quản trị')</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
    html,
    body {
        height: 100%;
        margin: 0;
    }

    .content-wrapper {
        overflow-y: auto;
        padding: 1rem;
    }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Menu Toggle -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <!-- Search -->
            <form class="form-inline ml-3">
                <div class="input-group input-group-sm">
                    <input class="form-control form-control-navbar" type="search" placeholder="Tìm kiếm"
                        aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-navbar" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <!-- User Dropdown -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                        <i class="fas fa-user-circle fa-lg mr-1"></i>
                        <span>{{ Auth::user()->name ?? 'Tài khoản' }}</span>
                        <i class="fas fa-caret-down ml-1"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                        <span class="dropdown-header text-muted small">Xin chào,
                            {{ Auth::user()->name }}</span>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('frontend.home') }}" class="dropdown-item">
                            <i class="fas fa-home mr-2 text-primary"></i> Về trang người dùng
                        </a>
                        <a href="{{ route('admin.home') }}" class="dropdown-item">
                            <i class="fas fa-tachometer-alt mr-2 text-success"></i> Quản trị
                        </a>
                        <div class="dropdown-divider"></div>
                        @csrf
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="{{ route('admin.home') }}" class="brand-link">
            <img src="{{ $authUser && $authUser->avatar ? asset('storage/app/public/' . $authUser->avatar) : asset('img/avatar.jpg') }}"              
               alt="avatar" class="brand-image img-circle elevation-3">
                <span class="brand-text font-weight-light">Trang quản lý</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item"><a href="{{ route('admin.home') }}" class="nav-link"><i
                                    class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.banners') }}" class="nav-link"><i
                                    class="nav-icon fas fa-image"></i>
                                <p>Banner</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.products') }}" class="nav-link"><i
                                    class="nav-icon fas fa-box"></i>
                                <p>Quản lý sản phẩm</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.categories') }}" class="nav-link"><i
                                    class="nav-icon fas fa-list"></i>
                                <p>Quản lý danh mục</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.brands') }}" class="nav-link"><i
                                    class="nav-icon fas fa-tag"></i>
                                <p>Quản lý thương hiệu</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.orders') }}" class="nav-link"><i
                                    class="nav-icon fas fa-shopping-cart"></i>
                                <p>Quản lý đơn hàng</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.users') }}" class="nav-link"><i
                                    class="nav-icon fas fa-users"></i>
                                <p>Quản lý người dùng</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('admin.roles') }}" class="nav-link"><i
                                    class="nav-icon fas fa-user-shield"></i>
                                <p>Phân quyền</p>
                            </a></li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content -->
        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer text-center">
            <strong>Copyright &copy; <a href="#">Admin Panel</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <script>
    document.getElementById('toggleSidebar').addEventListener('click', function(e) {
        e.preventDefault();
        document.body.classList.toggle('sidebar-collapse');
    });
    </script>
</body>

</html>