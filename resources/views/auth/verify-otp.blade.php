@extends('layouts.client')

@section('title', 'Xác nhận OTP — Book Store')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-logo-icon mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.3rem;">
                    <i class="fas fa-envelope-open-text"></i>
                </span>
                <h3 class="fw-bold mb-1">Xác nhận email bằng OTP</h3>
                <p class="text-muted small mb-0">
                    Bước 2/2: Nhập mã OTP 6 chữ số đã được gửi tới
                    <strong class="text-dark">{{ $email }}</strong>
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 rounded-3 small mb-3">
                    <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                </div>
            @endif

            @if (session('dev_otp_notice'))
                <div class="alert alert-warning border-0 rounded-3 small mb-3">
                    <i class="fas fa-info-circle me-1"></i> {{ session('dev_otp_notice') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.otp.verify') }}" id="otpForm" class="auth-form" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="otp" class="form-label fw-semibold small">
                        Mã xác nhận OTP (6 chữ số) <span class="text-danger">*</span>
                    </label>
                    <input id="otp"
                           type="text"
                           name="otp"
                           value="{{ old('otp') }}"
                           inputmode="numeric"
                           maxlength="6"
                           autocomplete="one-time-code"
                           placeholder="Nhập 6 chữ số (VD: 123456)"
                           class="form-control form-control-lg text-center fw-bold @error('otp') is-invalid @enderror"
                           style="letter-spacing: 0.35em; font-size: 1.35rem;"
                           autofocus
                           required>
                    <div class="form-text auth-inline-msg">
                        Chỉ nhập 6 chữ số từ email xác nhận. Mã có hiệu lực trong
                        <strong id="otpExpireTimer">--:--</strong>.
                    </div>
                    @error('otp')
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div class="invalid-feedback" id="otpClientError"></div>
                </div>

                <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-semibold">
                    <i class="fas fa-check-double me-2"></i>Xác nhận & Hoàn tất đăng ký
                </button>
            </form>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <a href="{{ route('register') }}" class="text-muted small text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Sửa lại thông tin
                </a>

                <form method="POST" action="{{ route('register.otp.resend') }}">
                    @csrf
                    <button type="submit" id="resendBtn"
                            class="btn btn-link btn-sm text-primary fw-semibold text-decoration-none p-0"
                            {{ $resendWaitSeconds > 0 ? 'disabled' : '' }}>
                        @if($resendWaitSeconds > 0)
                            Gửi lại mã (<span id="resendTimer">{{ $resendWaitSeconds }}</span>s)
                        @else
                            <i class="fas fa-redo me-1"></i>Gửi lại mã OTP
                        @endif
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const otpInput = document.getElementById('otp');
    const otpErr = document.getElementById('otpClientError');
    const otpForm = document.getElementById('otpForm');

    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
        if (this.value.length === 6) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            otpErr.style.display = 'none';
        }
    });

    otpForm.addEventListener('submit', function (e) {
        if (!/^\d{6}$/.test(otpInput.value.trim())) {
            e.preventDefault();
            otpInput.classList.add('is-invalid');
            otpErr.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Vui lòng nhập đủ 6 chữ số OTP.';
            otpErr.style.display = 'block';
        }
    });

    // Expiry countdown
    let remain = {{ (int) $remainingSeconds }};
    const expireEl = document.getElementById('otpExpireTimer');
    function renderExpire() {
        if (!expireEl) return;
        if (remain <= 0) {
            expireEl.textContent = 'Đã hết hạn';
            expireEl.className = 'text-danger';
            return;
        }
        const m = String(Math.floor(remain / 60)).padStart(2, '0');
        const s = String(remain % 60).padStart(2, '0');
        expireEl.textContent = m + ':' + s;
        remain--;
        setTimeout(renderExpire, 1000);
    }
    renderExpire();

    // Resend cooldown
    let resendWait = {{ (int) $resendWaitSeconds }};
    const resendBtn = document.getElementById('resendBtn');
    if (resendWait > 0 && resendBtn) {
        const iv = setInterval(() => {
            resendWait--;
            if (resendWait <= 0) {
                clearInterval(iv);
                resendBtn.disabled = false;
                resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Gửi lại mã OTP';
            } else {
                const span = document.getElementById('resendTimer');
                if (span) span.textContent = resendWait;
            }
        }, 1000);
    }
})();
</script>
@endsection
