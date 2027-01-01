@extends('layouts.client')

@section('title', 'Đăng ký tài khoản — Book Store')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-7 col-lg-5">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-logo-icon mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-user-plus"></i>
                </span>
                <h3 class="fw-bold mb-1">Tạo tài khoản mới</h3>
                <p class="text-muted small mb-0">
                    Bước 1/2: Nhập thông tin đăng ký — chúng tôi sẽ gửi mã OTP xác nhận về email của bạn.
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 rounded-3 small mb-3">
                    <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('register'))
                <div class="alert alert-danger border-0 rounded-3 small mb-3">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first('register') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm" class="auth-form" novalidate>
                @csrf

                {{-- Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">
                        Tên đăng nhập <span class="text-danger">*</span>
                    </label>
                    <input id="username"
                           type="text"
                           name="username"
                           value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="VD: nguyenvana"
                           autocomplete="username"
                           required>
                    <div class="form-text auth-inline-msg" id="usernameHint">
                        3–30 ký tự, chỉ gồm chữ cái không dấu, số và dấu gạch dưới (<code>_</code>).
                    </div>
                    @error('username')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="invalid-feedback" id="usernameClientError"></div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">
                        Địa chỉ Email <span class="text-danger">*</span>
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="VD: ban@gmail.com"
                           autocomplete="email"
                           required>
                    <div class="form-text auth-inline-msg" id="emailHint">
                        Mã OTP 6 chữ số sẽ được gửi tới email này để kích hoạt tài khoản.
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="invalid-feedback" id="emailClientError"></div>
                </div>

                {{-- Fullname --}}
                <div class="mb-3">
                    <label for="fullname" class="form-label fw-semibold small">
                        Họ và tên <span class="text-danger">*</span>
                    </label>
                    <input id="fullname"
                           type="text"
                           name="fullname"
                           value="{{ old('fullname') }}"
                           class="form-control @error('fullname') is-invalid @enderror"
                           placeholder="VD: Nguyễn Văn A"
                           autocomplete="name"
                           required>
                    <div class="form-text auth-inline-msg">
                        Nhập họ tên đầy đủ (tối thiểu 2 ký tự) để hiển thị trên đơn hàng.
                    </div>
                    @error('fullname')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="invalid-feedback" id="fullnameClientError"></div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">
                        Mật khẩu <span class="text-danger">*</span>
                    </label>
                    <input id="password"
                           type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Nhập mật khẩu tối thiểu 6 ký tự"
                           autocomplete="new-password"
                           required>
                    <div class="form-text auth-inline-msg" id="passwordHint">
                        Tối thiểu 6 ký tự. Nên kết hợp chữ hoa, chữ thường và số để bảo mật tốt hơn.
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="invalid-feedback" id="passwordClientError"></div>
                </div>

                {{-- Confirm Password --}}
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">
                        Xác nhận mật khẩu <span class="text-danger">*</span>
                    </label>
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Nhập lại mật khẩu phía trên"
                           autocomplete="new-password"
                           required>
                    <div class="form-text auth-inline-msg" id="confirmHint">
                        Nhập lại chính xác mật khẩu vừa tạo.
                    </div>
                    <div class="invalid-feedback" id="confirmClientError"></div>
                </div>

                <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-semibold">
                    <i class="fas fa-paper-plane me-2"></i>Gửi mã OTP xác nhận
                </button>

                <div class="text-center mt-3 small text-muted">
                    Đã có tài khoản?
                    <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Đăng nhập ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const fullname = document.getElementById('fullname');
    const password = document.getElementById('password');
    const confirmPw = document.getElementById('password_confirmation');
    const form = document.getElementById('registerForm');

    function setState(input, errEl, isValid, msg) {
        if (!input || !errEl) return;
        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            errEl.textContent = '';
            errEl.style.display = 'none';
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            errEl.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>' + msg;
            errEl.style.display = 'block';
        }
    }

    function checkUsername() {
        const val = username.value.trim();
        const err = document.getElementById('usernameClientError');
        if (!val) return setState(username, err, false, 'Vui lòng nhập tên đăng nhập.'), false;
        if (val.length < 3 || val.length > 30) return setState(username, err, false, 'Tên đăng nhập phải từ 3 đến 30 ký tự.'), false;
        if (!/^[a-zA-Z0-9_]+$/.test(val)) return setState(username, err, false, 'Chỉ được dùng chữ không dấu, số và dấu gạch dưới (_).'), false;
        return setState(username, err, true, ''), true;
    }

    function checkEmail() {
        const val = email.value.trim();
        const err = document.getElementById('emailClientError');
        if (!val) return setState(email, err, false, 'Vui lòng nhập địa chỉ email.'), false;
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return setState(email, err, false, 'Email chưa đúng định dạng (VD: ten@gmail.com).'), false;
        return setState(email, err, true, ''), true;
    }

    function checkFullname() {
        const val = fullname.value.trim();
        const err = document.getElementById('fullnameClientError');
        if (!val) return setState(fullname, err, false, 'Vui lòng nhập họ và tên.'), false;
        if (val.length < 2) return setState(fullname, err, false, 'Họ và tên phải có ít nhất 2 ký tự.'), false;
        return setState(fullname, err, true, ''), true;
    }

    function checkPassword() {
        const val = password.value;
        const err = document.getElementById('passwordClientError');
        const hint = document.getElementById('passwordHint');
        if (!val) return setState(password, err, false, 'Vui lòng nhập mật khẩu.'), false;
        if (val.length < 6) return setState(password, err, false, 'Mật khẩu cần ít nhất 6 ký tự (hiện có ' + val.length + ').'), false;
        if (hint) {
            const strong = val.length >= 8 && /[A-Za-z]/.test(val) && /\d/.test(val);
            hint.innerHTML = strong
                ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Mật khẩu mạnh, hợp lệ.</span>'
                : '<span class="text-primary"><i class="fas fa-info-circle me-1"></i>Mật khẩu hợp lệ (nên thêm chữ và số cho mạnh hơn).</span>';
        }
        return setState(password, err, true, ''), true;
    }

    function checkConfirm() {
        const val = confirmPw.value;
        const err = document.getElementById('confirmClientError');
        const hint = document.getElementById('confirmHint');
        if (!val) return setState(confirmPw, err, false, 'Vui lòng nhập lại mật khẩu để xác nhận.'), false;
        if (val !== password.value) return setState(confirmPw, err, false, 'Mật khẩu xác nhận chưa khớp.'), false;
        if (hint) hint.innerHTML = '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Mật khẩu xác nhận khớp.</span>';
        return setState(confirmPw, err, true, ''), true;
    }

    username.addEventListener('blur', checkUsername);
    username.addEventListener('input', () => { if (username.classList.contains('is-invalid')) checkUsername(); });
    email.addEventListener('blur', checkEmail);
    email.addEventListener('input', () => { if (email.classList.contains('is-invalid')) checkEmail(); });
    fullname.addEventListener('blur', checkFullname);
    password.addEventListener('input', () => { checkPassword(); if (confirmPw.value) checkConfirm(); });
    confirmPw.addEventListener('input', checkConfirm);

    form.addEventListener('submit', function (e) {
        const ok = [checkUsername(), checkEmail(), checkFullname(), checkPassword(), checkConfirm()].every(Boolean);
        if (!ok) {
            e.preventDefault();
        }
    });
})();
</script>
@endsection
