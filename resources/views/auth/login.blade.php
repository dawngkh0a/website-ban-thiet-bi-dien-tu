<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Viettel Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome cho biểu tượng -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS tùy chỉnh giống Viettel Store -->
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .login-container h2 {
            color: #D70000;
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-viettel {
            background-color: #D70000;
            color: #fff;
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 5px;
            width: 100%;
            transition: background-color 0.3s;
        }
        .btn-viettel:hover {
            background-color: #b30000;
        }
        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            background: #fff;
            color: #333;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .btn-social:hover {
            background-color: #f8f8f8;
        }
        .input-group i {
            z-index: 3;
            color: #999;
        }
        .form-control {
            padding-left: 40px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .password-toggle {
            position: relative;
        }
        .password-toggle-btn {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .password-toggle-indicator::before {
            content: '\f06e'; /* Font Awesome eye icon */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #999;
        }
        .password-toggle-check:checked ~ .password-toggle-indicator::before {
            content: '\f070'; /* Font Awesome eye-slash icon */
        }
        .alert i {
            margin-right: 8px;
        }
        .text-viettel {
            color: #D70000;
            font-weight: 500;
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #999;
            font-size: 14px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
            margin: 0 10px;
        }
        .logo {
            display: block;
            margin: 0 auto 20px;
            max-width: 150px;
        }
        @media (max-width: 576px) {
            .login-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Đăng nhập</h2>
        <form method="post" action="{{ route('login') }}" class="needs-validation" novalidate>
            @csrf
            @if(session('warning'))
                <div class="alert alert-danger fs-sm" role="alert">
                    <i class="fas fa-exclamation-circle"></i>{{ session('warning') }}
                </div>
            @endif
            @error('email')
                <div class="alert alert-danger fs-sm" role="alert">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
            <div class="input-group mb-3">
                <i class="fas fa-envelope position-absolute top-50 translate-middle-y fs-base ms-3"></i>
                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Email/Số điện thoại" required />
            </div>
            <div class="input-group mb-3">
                <i class="fas fa-lock position-absolute top-50 translate-middle-y fs-base ms-3"></i>
                <div class="password-toggle w-100">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Mật khẩu" required />
                    <label class="password-toggle-btn" aria-label="Hiện/Ẩn mật khẩu">
                        <input class="password-toggle-check" type="checkbox" />
                        <span class="password-toggle-indicator"></span>
                    </label>
                </div>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} />
                    <label class="form-check-label" for="remember">Ghi nhớ tôi</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="text-viettel fs-sm" href="{{ route('password.request') }}">Quên mật khẩu?</a>
                @endif
            </div>
            <button class="btn btn-viettel" type="submit">
                <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
            </button>
        </form>
        <div class="divider">HOẶC</div>
        <div class="d-flex flex-column gap-2 mb-3">
            <a class="btn-social" href="#" data-bs-toggle="tooltip" title="Đăng nhập với Google">
                <i class="fab fa-google"></i> Đăng nhập với Google
            </a>
            <a class="btn-social" href="#" data-bs-toggle="tooltip" title="Đăng nhập với Facebook">
                <i class="fab fa-facebook-f"></i> Đăng nhập với Facebook
            </a>
            <a class="btn-social" href="#" data-bs-toggle="tooltip" title="Đăng nhập với OTP">
                <i class="fas fa-mobile-alt"></i> Đăng nhập với OTP
            </a>
        </div>
        <div class="text-center">
            @if (Route::has('register'))
                <span>Bạn chưa có tài khoản? </span>
                <a class="text-viettel fs-sm" href="{{ route('user.register') }}">Đăng ký ngay</a>
            @endif
        </div>
    </div>

    <!-- Bootstrap JS và Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <!-- JavaScript để kích hoạt tooltip -->
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>