@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng #' . $order->order_id . ' — BookStore Admin')
@section('page_title', 'Chi tiết đơn hàng #' . $order->order_id)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="p-4 border-bottom">
                <h6 class="fw-bold mb-0">Sản phẩm trong đơn</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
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
                                <td class="fw-semibold">{{ $item->title ?? ('Sách #' . $item->book_id) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                <td class="text-end fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-top text-end fs-5 fw-bold text-danger">
                Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }} đ
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Trạng thái đơn hàng</h6>
                <x-order-status-badge :status="$order->status" />
            </div>
            <form action="{{ route('admin.orders.update', $order->order_id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <select name="status" class="form-select">
                        @foreach(['pending' => 'Chờ xác nhận', 'processing' => 'Đang chuẩn bị hàng', 'shipped' => 'Đang giao hàng', 'delivered' => 'Đã giao hàng', 'cancelled' => 'Đã hủy'] as $val => $label)
                            <option value="{{ $val }}" {{ strtolower((string) $order->status) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                    Cập nhật trạng thái
                </button>
            </form>
        </div>

        <div class="admin-card p-4 small">
            <h6 class="fw-bold mb-3">Thông tin khách hàng</h6>
            <p class="mb-2"><strong>Người nhận:</strong> {{ $order->fullname }}</p>
            <p class="mb-2"><strong>SĐT:</strong> {{ $order->phone }}</p>
            <p class="mb-2"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
            <p class="mb-2"><strong>Thanh toán:</strong> {{ $order->payment_method }}</p>
            <p class="mb-0"><strong>Ghi chú:</strong> {{ $order->notes ?: 'Không có' }}</p>
        </div>
    </div>
</div>
@endsection
