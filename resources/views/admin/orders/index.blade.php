@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng — BookStore Admin')
@section('page_title', 'Quản lý Đơn hàng')

@section('content')
<div class="admin-card overflow-hidden">
    <div class="p-4 border-bottom d-flex flex-wrap gap-2">
        @foreach(['' => 'Tất cả', 'pending' => 'Chờ xử lý', 'processing' => 'Đang xử lý', 'shipped' => 'Đang giao', 'delivered' => 'Hoàn thành', 'cancelled' => 'Đã hủy'] as $key => $label)
            <a href="{{ route('admin.orders.index', $key ? ['status' => $key] : []) }}"
               class="btn btn-sm rounded-pill px-3 {{ request('status', '') === $key ? 'btn-primary' : 'btn-light border' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Địa chỉ</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th class="text-center">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">#{{ $order->order_id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $order->fullname }}</div>
                            <small class="text-muted">{{ $order->phone }}</small>
                        </td>
                        <td class="small text-muted" style="max-width: 240px;">{{ $order->shipping_address }}</td>
                        <td><x-order-status-badge :status="$order->status" /></td>
                        <td class="text-end fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                        <td class="small text-muted">{{ $order->created_at }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                Quản lý
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không có đơn hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $orders->links('vendor.pagination.bookstore') }}
@endsection
