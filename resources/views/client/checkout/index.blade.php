@extends('layouts.client')

@section('title', 'Thanh toán đơn hàng — Book Store')

@section('content')
<div class="container py-3">
    <h3 class="fw-bold mb-4"><i class="fas fa-credit-card me-2 text-primary"></i>Thanh toán đơn hàng</h3>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="bg-white rounded-4 border shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Thông tin giao hàng</h5>
                        <a href="{{ route('address.create') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="fas fa-plus me-1"></i>Thêm vào sổ địa chỉ
                        </a>
                    </div>

                    @if(count($addresses) > 0)
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted">Chọn địa chỉ đã lưu</label>
                            @foreach($addresses as $addr)
                                <div class="form-check border rounded-3 p-3 mb-2">
                                    <input class="form-check-input" type="radio" name="address_id"
                                           id="addr_{{ $addr->address_id }}" value="{{ $addr->address_id }}"
                                           onchange="toggleNewAddressBox()"
                                           {{ old('address_id') ? (old('address_id') == $addr->address_id ? 'checked' : '') : ($addr->is_default ? 'checked' : '') }}>
                                    <label class="form-check-label w-100" for="addr_{{ $addr->address_id }}">
                                        <strong>{{ $addr->fullname }}</strong> ({{ $addr->phone }})
                                        @if($addr->is_default)
                                            <span class="badge bg-primary rounded-pill ms-1">Mặc định</span>
                                        @endif
                                        <div class="text-muted small mt-1">
                                            {{ implode(', ', array_filter([$addr->street, $addr->ward, $addr->district, $addr->city])) }}
                                        </div>
                                    </label>
                                </div>
                            @endforeach

                            <div class="form-check border rounded-3 p-3">
                                <input class="form-check-input" type="radio" name="address_id"
                                       id="addr_new" value="new"
                                       onchange="toggleNewAddressBox()"
                                       {{ old('address_id') === 'new' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-primary" for="addr_new">
                                    <i class="fas fa-map-marker-alt me-1"></i> Giao đến địa chỉ mới
                                </label>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="address_id" value="new">
                    @endif

                    {{-- New Address Box (2-tier Vietnam 2025 administrative boundaries) --}}
                    <div id="newAddressBox" class="mt-3 pt-3 {{ count($addresses) > 0 ? 'border-top' : '' }}">
                        <div class="mb-3">
                            <span class="fw-semibold small text-dark">Địa chỉ nhận hàng</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="fullname" class="form-control"
                                       value="{{ old('fullname', $user->fullname) }}" placeholder="Nhập tên người nhận">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ old('phone', $user->phone) }}" placeholder="VD: 0912345678">
                            </div>

                            <div class="col-md-6">
                                <label for="checkout_city" class="form-label small fw-semibold">
                                    Tỉnh / Thành phố <span class="text-danger">*</span>
                                </label>
                                <select name="city" id="checkout_city" class="form-select" data-selected="{{ old('city', '') }}">
                                    <option value="">-- Chọn Tỉnh / Thành phố --</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="checkout_ward" class="form-label small fw-semibold">
                                    Phường / Xã / Đặc khu <span class="text-danger">*</span>
                                </label>
                                <select name="ward" id="checkout_ward" class="form-select" data-selected="{{ old('ward', '') }}" disabled>
                                    <option value="">-- Chọn Phường / Xã --</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="checkout_street" class="form-label small fw-semibold">
                                    Số nhà, khu phố <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="street" id="checkout_street" class="form-control"
                                       value="{{ old('street') }}" placeholder="VD: Số 12, Khu phố 3, Đường Lê Lợi">
                            </div>

                            <div class="col-12">
                                <div id="addressPreview" class="small text-muted bg-light rounded-3 px-3 py-2 border d-none">
                                    <i class="fas fa-location-dot text-primary me-1"></i>
                                    Địa chỉ giao: <strong id="addressPreviewText" class="text-dark"></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="paymentMethodSelect" class="form-label small fw-semibold">Phương thức thanh toán</label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-select">
                                <option value="COD" {{ old('payment_method') === 'COD' ? 'selected' : '' }}>Thanh toán khi nhận hàng (COD)</option>
                                <option value="Banking" {{ old('payment_method') === 'Banking' ? 'selected' : '' }}>Chuyển khoản ngân hàng (Vietcombank QR)</option>
                            </select>
                            <input type="hidden" name="banking_paid" id="bankingPaidInput" value="{{ old('banking_paid', '0') }}">
                        </div>

                        {{-- Vietcombank Mock QR Payment Box --}}
                        <div class="col-12 d-none" id="vcbQrBox">
                            <div class="rounded-4 overflow-hidden border" style="border-color: #00703c !important;">
                                <div class="px-4 py-3 text-white d-flex justify-content-between align-items-center"
                                     style="background: linear-gradient(135deg, #00703c, #00522c);">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-university fs-5"></i>
                                        <div>
                                            <div class="fw-bold">Vietcombank — Quét mã QR thanh toán</div>
                                            <div style="font-size: 0.75rem; opacity: 0.88;">Tự động duyệt đơn sang bước Đang chuẩn bị hàng ngay khi thanh toán</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-white text-success fw-bold">VietQR</span>
                                </div>

                                <div class="p-4 bg-white">
                                    <div class="row g-4 align-items-center">
                                        <div class="col-sm-5 text-center">
                                            <div class="p-3 bg-white border rounded-3 d-inline-block shadow-sm">
                                                {{-- Mock Vietcombank QR SVG --}}
                                                <svg width="168" height="168" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">
                                                    <rect width="21" height="21" fill="#ffffff"/>
                                                    <!-- Finder top-left -->
                                                    <rect x="1" y="1" width="7" height="7" fill="#00703c"/>
                                                    <rect x="2" y="2" width="5" height="5" fill="#ffffff"/>
                                                    <rect x="3" y="3" width="3" height="3" fill="#00703c"/>
                                                    <!-- Finder top-right -->
                                                    <rect x="13" y="1" width="7" height="7" fill="#00703c"/>
                                                    <rect x="14" y="2" width="5" height="5" fill="#ffffff"/>
                                                    <rect x="15" y="3" width="3" height="3" fill="#00703c"/>
                                                    <!-- Finder bottom-left -->
                                                    <rect x="1" y="13" width="7" height="7" fill="#00703c"/>
                                                    <rect x="2" y="14" width="5" height="5" fill="#ffffff"/>
                                                    <rect x="3" y="15" width="3" height="3" fill="#00703c"/>
                                                    <!-- Mock data modules -->
                                                    <rect x="9" y="1" width="1" height="1" fill="#0f172a"/>
                                                    <rect x="11" y="1" width="1" height="2" fill="#0f172a"/>
                                                    <rect x="9" y="3" width="2" height="1" fill="#0f172a"/>
                                                    <rect x="10" y="5" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="1" y="9" width="2" height="1" fill="#0f172a"/>
                                                    <rect x="4" y="9" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="7" y="9" width="1" height="3" fill="#0f172a"/>
                                                    <rect x="9" y="8" width="3" height="3" fill="#00703c"/>
                                                    <rect x="10" y="9" width="1" height="1" fill="#ffffff"/>
                                                    <rect x="13" y="9" width="2" height="1" fill="#0f172a"/>
                                                    <rect x="16" y="9" width="3" height="2" fill="#0f172a"/>
                                                    <rect x="2" y="11" width="2" height="1" fill="#0f172a"/>
                                                    <rect x="9" y="12" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="12" y="11" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="15" y="12" width="2" height="1" fill="#0f172a"/>
                                                    <rect x="18" y="12" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="9" y="15" width="1" height="2" fill="#0f172a"/>
                                                    <rect x="11" y="14" width="2" height="2" fill="#0f172a"/>
                                                    <rect x="14" y="14" width="3" height="2" fill="#0f172a"/>
                                                    <rect x="10" y="18" width="3" height="2" fill="#0f172a"/>
                                                    <rect x="14" y="17" width="2" height="3" fill="#0f172a"/>
                                                    <rect x="17" y="16" width="3" height="2" fill="#0f172a"/>
                                                    <rect x="18" y="19" width="2" height="1" fill="#00703c"/>
                                                </svg>
                                            </div>
                                            <div class="text-muted mt-2" style="font-size: 0.72rem;">
                                                Mã QR mô phỏng (Demo Vietcombank)
                                            </div>
                                        </div>

                                        <div class="col-sm-7 small">
                                            <div class="mb-2"><span class="text-muted">Ngân hàng:</span> <strong class="text-success">Vietcombank (VCB)</strong></div>
                                            <div class="mb-2"><span class="text-muted">Số tài khoản:</span> <strong class="font-monospace">1028 6688 9999</strong></div>
                                            <div class="mb-2"><span class="text-muted">Chủ tài khoản:</span> <strong>BOOK STORE VIETNAM</strong></div>
                                            <div class="mb-2"><span class="text-muted">Số tiền:</span> <strong class="text-danger fs-6">{{ number_format($total, 0, ',', '.') }} đ</strong></div>
                                            <div class="mb-3"><span class="text-muted">Nội dung CK:</span> <code class="px-2 py-1 bg-light rounded">BOOKSTORE TT {{ $user->user_id }}</code></div>

                                            <div id="vcbPayPendingWrap">
                                                <button type="button" id="confirmVcbPayBtn"
                                                        class="btn btn-success rounded-pill w-100 fw-semibold py-2"
                                                        style="background: #00703c; border-color: #00703c;">
                                                    <i class="fas fa-qrcode me-1"></i> Xác nhận đã thanh toán Vietcombank
                                                </button>
                                            </div>

                                            <div id="vcbPaySuccessWrap" class="alert alert-success border-0 rounded-3 py-2 px-3 mb-0 d-none">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <strong>Đã ghi nhận thanh toán thành công!</strong>
                                                <div style="font-size: 0.76rem;">Đơn hàng sẽ chuyển thẳng sang bước <strong>Đang chuẩn bị hàng</strong> khi bạn bấm Đặt hàng.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Ghi chú</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Ghi chú cho người giao hàng...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-white rounded-4 border shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Đơn hàng ({{ count($items) }} sản phẩm)</h5>
                    @foreach($items as $item)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-semibold small">{{ $item->title }}</div>
                                <small class="text-muted">SL: {{ $item->quantity }} × {{ number_format($item->unit_price, 0, ',', '.') }} đ</small>
                            </div>
                            <div class="fw-semibold small">{{ number_format($item->line_total, 0, ',', '.') }} đ</div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-3 small">
                        <span class="text-muted">Tạm tính</span>
                        <span>{{ number_format($subtotal, 0, ',', '.') }} đ</span>
                    </div>
                    @if(($discountAmount ?? 0) > 0 && !empty($coupon))
                        <div class="d-flex justify-content-between mt-2 small text-success">
                            <span>Mã giảm giá ({{ $coupon->code }})</span>
                            <span>-{{ number_format($discountAmount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mt-2 small">
                        <span class="text-muted">Phí vận chuyển</span>
                        <span>{{ number_format($shippingFee, 0, ',', '.') }} đ</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold text-danger mb-4">
                        <span>Tổng cộng</span>
                        <span>{{ number_format($total, 0, ',', '.') }} đ</span>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold">
                        Xác nhận đặt hàng
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary rounded-pill w-100 mt-2">
                        Quay lại giỏ hàng
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function toggleNewAddressBox() {
    const newRadio = document.getElementById('addr_new');
    const box = document.getElementById('newAddressBox');
    if (!box || !newRadio) return;
    box.style.display = newRadio.checked ? 'block' : 'none';
}

(function () {
    toggleNewAddressBox();

    const citySelect = document.getElementById('checkout_city');
    const wardSelect = document.getElementById('checkout_ward');
    const streetInput = document.getElementById('checkout_street');
    const previewWrap = document.getElementById('addressPreview');
    const previewText = document.getElementById('addressPreviewText');
    let provincesData = [];

    function updatePreview() {
        const parts = [streetInput.value.trim(), wardSelect.value, citySelect.value].filter(Boolean);
        if (parts.length > 0) {
            previewText.textContent = parts.join(', ');
            previewWrap.classList.remove('d-none');
        } else {
            previewWrap.classList.add('d-none');
        }
    }

    function populateWards(provinceName, preselectWard) {
        wardSelect.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
        const found = provincesData.find(p => p.name === provinceName);
        if (!found || !Array.isArray(found.wards)) {
            wardSelect.disabled = true;
            updatePreview();
            return;
        }
        found.wards.forEach(w => {
            const opt = document.createElement('option');
            opt.value = w.name;
            opt.textContent = w.name;
            if (preselectWard && w.name === preselectWard) opt.selected = true;
            wardSelect.appendChild(opt);
        });
        wardSelect.disabled = false;
        updatePreview();
    }

    fetch('{{ asset("data/vn-addresses-v2.json") }}')
        .then(r => r.json())
        .then(data => {
            provincesData = data;
            const selectedCity = citySelect.dataset.selected || '';
            const selectedWard = wardSelect.dataset.selected || '';

            data.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.name;
                opt.textContent = p.name;
                if (selectedCity && p.name === selectedCity) opt.selected = true;
                citySelect.appendChild(opt);
            });

            if (selectedCity) {
                populateWards(selectedCity, selectedWard);
            }
        });

    citySelect.addEventListener('change', () => populateWards(citySelect.value, ''));
    wardSelect.addEventListener('change', updatePreview);
    streetInput.addEventListener('input', updatePreview);

    // Vietcombank QR toggle & mock payment confirmation
    const paymentSelect = document.getElementById('paymentMethodSelect');
    const vcbQrBox = document.getElementById('vcbQrBox');
    const bankingPaidInput = document.getElementById('bankingPaidInput');
    const confirmVcbBtn = document.getElementById('confirmVcbPayBtn');
    const pendingWrap = document.getElementById('vcbPayPendingWrap');
    const successWrap = document.getElementById('vcbPaySuccessWrap');

    function syncPaymentUI() {
        if (!paymentSelect || !vcbQrBox) return;
        const isBanking = paymentSelect.value === 'Banking';
        vcbQrBox.classList.toggle('d-none', !isBanking);
        if (!isBanking) {
            bankingPaidInput.value = '0';
            pendingWrap.classList.remove('d-none');
            successWrap.classList.add('d-none');
        } else if (bankingPaidInput.value === '1') {
            pendingWrap.classList.add('d-none');
            successWrap.classList.remove('d-none');
        }
    }

    if (paymentSelect) {
        paymentSelect.addEventListener('change', syncPaymentUI);
        syncPaymentUI();
    }

    if (confirmVcbBtn) {
        confirmVcbBtn.addEventListener('click', function () {
            confirmVcbBtn.disabled = true;
            confirmVcbBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang kiểm tra giao dịch Vietcombank...';
            setTimeout(() => {
                bankingPaidInput.value = '1';
                pendingWrap.classList.add('d-none');
                successWrap.classList.remove('d-none');
            }, 900);
        });
    }
})();
</script>
@endsection
