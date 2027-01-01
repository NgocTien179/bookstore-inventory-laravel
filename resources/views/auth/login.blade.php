@extends('layouts.client')

@section('title', 'Đăng nhập — Book Store')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-logo-icon mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-sign-in-alt"></i>
                </span>
                <h3 class="fw-bold mb-1">Đăng nhập</h3>
                <p class="text-muted small mb-0">Chào mừng bạn quay lại Book Store</p>
            </div>

            @if(request('msg') == 'require')
                <div class="alert alert-info border-0 rounded-3 small mb-3">
                    <i class="fas fa-info-circle me-1"></i> Bạn hãy đăng nhập để tiếp tục mua hàng.
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success border-0 rounded-3 small mb-3">
                    <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-danger border-0 rounded-3 small mb-3">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first('login') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">
                        Tên đăng nhập hoặc Email <span class="text-danger">*</span>
                    </label>
                    <input id="username"
                           type="text"
                           name="username"
                           value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Nhập tên đăng nhập hoặc email"
                           required
                           autofocus>
                    <div class="form-text auth-inline-msg">
                        Dùng tên đăng nhập (VD: <code>admin_user</code>) hoặc email đã đăng ký.
                    </div>
                    @error('username')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">
                        Mật khẩu <span class="text-danger">*</span>
                    </label>
                    <input id="password"
                           type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Nhập mật khẩu của bạn"
                           required>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ghi nhớ đăng nhập</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">
                        Quên mật khẩu?
                    </a>
                </div>

                <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-semibold">
                    Đăng nhập
                </button>

                <div class="text-center mt-3 small text-muted">
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Đăng ký ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
