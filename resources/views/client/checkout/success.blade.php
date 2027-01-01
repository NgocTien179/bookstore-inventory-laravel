@extends('layouts.client')

@section('title', 'Đặt hàng thành công — Book Store')

@section('content')
<div class="container py-5">
    <div class="bg-white rounded-4 border shadow-sm p-5 text-center mx-auto" style="max-width: 600px;">
        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
        <h3 class="fw-bold text-success">Đặt hàng thành công!</h3>
        <p class="text-muted mt-2 mb-2">
            Mã đơn hàng của bạn là <strong>#{{ $order->order_id }}</strong>.
        </p>

        <div class="mb-3">
            Trạng thái hiện tại: <x-order-status-badge :status="$order->status" />
        </div>

        @if(strtolower((string) $order->payment_method) === 'banking')
            <div class="alert alert-success border-0 rounded-3 small mb-3">
                <i class="fas fa-university me-1"></i>
                Đã ghi nhận thanh toán qua <strong>Vietcombank</strong>. Đơn hàng đã bỏ qua bước chờ xác nhận và đang được chuẩn bị hàng!
            </div>
        @endif

        <p class="mb-4">
            Tổng thanh toán: <strong class="text-danger fs-5">{{ number_format($order->total_amount, 0, ',', '.') }} đ</strong>
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('orders.show', $order->order_id) }}" class="btn btn-primary rounded-pill px-4 fw-semibold">Xem chi tiết đơn hàng</a>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4">Về trang chủ</a>
        </div>
    </div>
</div>
@endsection
