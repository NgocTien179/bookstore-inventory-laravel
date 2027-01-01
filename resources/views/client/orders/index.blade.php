@extends('layouts.client')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-box me-2 text-primary"></i>Đơn hàng của tôi</h3>

    @if($orders->count() > 0)
        <div class="table-responsive bg-white rounded shadow-sm p-3">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Địa chỉ giao</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-center">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="fw-bold">#{{ $order->order_id }}</td>
                            <td>{{ $order->created_at }}</td>
                            <td>{{ $order->shipping_address }}</td>
                            <td><x-order-status-badge :status="$order->status" /></td>
                            <td class="text-end fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                            <td class="text-center">
                                <a href="{{ route('orders.show', $order->order_id) }}" class="btn btn-sm btn-outline-primary">Xem</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links('vendor.pagination.bookstore') }}
    @else
        <div class="bg-white rounded shadow-sm p-5 text-center">
            <p class="text-muted mb-3">Bạn chưa có đơn hàng nào.</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    @endif
</div>
@endsection
