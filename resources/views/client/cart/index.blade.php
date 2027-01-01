@extends('layouts.client')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2 text-primary"></i>Giỏ hàng của bạn</h3>

    @if(count($items) > 0)
        <div class="table-responsive bg-white rounded shadow-sm p-3">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-center" style="width: 170px;">Số lượng</th>
                        <th class="text-end">Thành tiền</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item->link_images ? (str_starts_with($item->link_images, 'http') ? $item->link_images : asset($item->link_images)) : asset('images/no-image.jpg') }}"
                                         style="width: 56px; height: 72px; object-fit: contain;" class="rounded border">
                                    <div>
                                        <a href="{{ url('/books/' . $item->book_id) }}" class="fw-semibold text-decoration-none text-dark">
                                            {{ $item->title }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end text-danger fw-semibold">
                                {{ number_format($item->unit_price, 0, ',', '.') }} đ
                            </td>
                            <td>
                                <form action="{{ route('cart.update') }}" method="POST" class="d-flex justify-content-center gap-1">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $item->cart_item_id }}">
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm text-center" style="width: 70px;">
                                    <button class="btn btn-sm btn-outline-primary">Lưu</button>
                                </form>
                            </td>
                            <td class="text-end fw-bold">
                                {{ number_format($item->line_total, 0, ',', '.') }} đ
                            </td>
                            <td class="text-center">
                                <form action="{{ route('cart.delete') }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $item->cart_item_id }}">
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-sm p-4 h-100">
                    <h6 class="fw-bold mb-2"><i class="fas fa-ticket-alt text-primary me-2"></i>Mã giảm giá</h6>
                    @if(!empty($coupon))
                        <div class="alert alert-success border-0 rounded-3 d-flex justify-content-between align-items-center py-2 px-3 mb-2">
                            <span class="small">
                                Đang áp dụng: <strong>{{ $coupon->code }}</strong>
                                (-{{ number_format($discountAmount, 0, ',', '.') }} đ)
                            </span>
                            <a href="{{ route('cart.remove_coupon') }}" class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2">Gỡ</a>
                        </div>
                    @else
                        <form action="{{ route('cart.apply_coupon') }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" class="form-control form-control-sm"
                                   placeholder="Nhập mã (VD: WELCOME2025, BLACKFRIDAY)" required>
                            <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">Áp dụng</button>
                        </form>
                    @endif
                    <div class="mt-3">
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="fas fa-arrow-left me-1"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-sm p-4 text-md-end h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Tạm tính</span>
                            <span>{{ number_format($subtotal, 0, ',', '.') }} đ</span>
                        </div>
                        @if(($discountAmount ?? 0) > 0)
                            <div class="d-flex justify-content-between small text-success mb-2">
                                <span>Giảm giá ({{ $coupon->code }})</span>
                                <span>-{{ number_format($discountAmount, 0, ',', '.') }} đ</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between fs-5 fw-bold mb-3">
                            <span>Thành tiền</span>
                            <span class="text-danger">{{ number_format(max(0, $subtotal - ($discountAmount ?? 0)), 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            Tiến hành thanh toán <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded shadow-sm p-5 text-center">
            <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Giỏ hàng của bạn đang trống</h5>
            <a href="{{ url('/') }}" class="btn btn-primary mt-3">Khám phá sách ngay</a>
        </div>
    @endif
</div>
@endsection
