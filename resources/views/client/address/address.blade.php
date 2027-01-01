@extends('layouts.client')

@section('title', (isset($address) ? 'Chỉnh sửa địa chỉ' : 'Thêm địa chỉ mới') . ' — Book Store')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-map-marked-alt text-primary me-2"></i>
                        {{ isset($address) ? 'Chỉnh sửa địa chỉ' : 'Thêm địa chỉ mới' }}
                    </h4>
                </div>

                <form method="POST" action="{{ isset($address) ? url('address/update/'.$address->address_id) : route('address.store') }}">
                    @csrf
                    <input type="hidden" name="district" value="">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="fullname" class="form-control"
                                   value="{{ old('fullname', $address->fullname ?? '') }}" placeholder="Nhập tên người nhận" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $address->phone ?? '') }}" placeholder="Ví dụ: 0912345678" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="addr_city" class="form-label fw-semibold small">Tỉnh / Thành phố <span class="text-danger">*</span></label>
                            <select name="city" id="addr_city" class="form-select"
                                    data-selected="{{ old('city', $address->city ?? '') }}" required>
                                <option value="">-- Chọn Tỉnh / Thành phố --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addr_ward" class="form-label fw-semibold small">Phường / Xã / Đặc khu <span class="text-danger">*</span></label>
                            <select name="ward" id="addr_ward" class="form-select"
                                    data-selected="{{ old('ward', $address->ward ?? '') }}" required disabled>
                                <option value="">-- Chọn Phường / Xã --</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="addr_street" class="form-label fw-semibold small">Số nhà, khu phố <span class="text-danger">*</span></label>
                        <input type="text" name="street" id="addr_street" class="form-control"
                               value="{{ old('street', $address->street ?? '') }}"
                               placeholder="VD: Số 12, Khu phố 3, Đường Lê Lợi" required>
                    </div>

                    @if(!isset($address))
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_default" id="is_default">
                            <label class="form-check-label fw-semibold small" for="is_default">Đặt làm địa chỉ mặc định</label>
                        </div>
                    </div>
                    @endif

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('checkout.index') }}" class="btn btn-light w-100 border rounded-pill py-2 fw-semibold">Quay lại</a>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                                {{ isset($address) ? 'Cập nhật' : 'Lưu địa chỉ' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const citySelect = document.getElementById('addr_city');
    const wardSelect = document.getElementById('addr_ward');
    let provincesData = [];

    function populateWards(provinceName, preselectWard) {
        wardSelect.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
        const found = provincesData.find(p => p.name === provinceName);
        if (!found || !Array.isArray(found.wards)) {
            wardSelect.disabled = true;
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
})();
</script>
@endsection
