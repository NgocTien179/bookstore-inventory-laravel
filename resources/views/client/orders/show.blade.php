@extends('layouts.client')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Chi tiết đơn hàng #{{ $order->order_id }}</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
    </div>

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Người nhận:</strong> {{ $order->fullname }}</p>
                <p class="mb-1"><strong>Số điện thoại:</strong> {{ $order->phone }}</p>
                <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Trạng thái:</strong> <x-order-status-badge :status="$order->status" /></p>
                <p class="mb-1"><strong>Thanh toán:</strong>
                    {{ strtoupper((string) $order->payment_method) === 'COD' ? 'Thanh toán khi nhận hàng (COD)' : (strtolower((string) $order->payment_method) === 'banking' ? 'Chuyển khoản ngân hàng' : $order->payment_method) }}
                </p>
                <p class="mb-0"><strong>Ngày đặt:</strong> {{ $order->created_at }}</p>
            </div>
        </div>

        @if(strtolower((string) $order->status) === 'pending')
            <form action="{{ route('orders.cancel', $order->order_id) }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">
                @csrf
                <button class="btn btn-sm btn-danger">Hủy đơn hàng</button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded shadow-sm p-4">
        <h5 class="fw-bold mb-3">Sản phẩm</h5>
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sách</th>
                    <th class="text-center">SL</th>
                    <th class="text-end">Đơn giá</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->title ?? ('Sách #' . $item->book_id) }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                        <td class="text-end fw-semibold">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-end mt-3 fs-5 fw-bold text-danger">
            Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }} đ
        </div>
    </div>
</div>
@endsection
