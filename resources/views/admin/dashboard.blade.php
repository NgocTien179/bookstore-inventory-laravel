@extends('layouts.admin')

@section('title', 'Dashboard — BookStore Admin')
@section('page_title', 'Tổng quan hệ thống')

@section('content')

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium mb-1">Tổng doanh thu</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($stats['revenue'], 0, ',', '.') }} đ</div>
                    <div class="small text-success mt-1"><i class="fas fa-chart-line me-1"></i>Không tính đơn hủy</div>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium mb-1">Đơn hàng</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($stats['orders']) }}</div>
                    <div class="small text-warning mt-1"><i class="fas fa-clock me-1"></i>{{ $stats['pending_orders'] }} đơn chờ xử lý</div>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium mb-1">Đầu sách</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($stats['books']) }}</div>
                    <div class="small text-danger mt-1"><i class="fas fa-exclamation-triangle me-1"></i>{{ $stats['low_stock'] }} sách sắp hết kho</div>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium mb-1">Người dùng</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($stats['users']) }}</div>
                    <div class="small text-muted mt-1"><i class="fas fa-tags me-1"></i>{{ $stats['categories'] }} danh mục sách</div>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Orders --}}
    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Đơn hàng gần đây</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Xem tất cả
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Tổng tiền</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-bold">#{{ $order->order_id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->fullname }}</div>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td><x-order-status-badge :status="$order->status" /></td>
                                <td class="text-end fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-light border rounded-pill px-3">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Selling Books --}}
    <div class="col-lg-4">
        <div class="admin-card overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Sách bán chạy nhất</h6>
                <a href="{{ route('admin.books.index') }}" class="text-primary small fw-semibold text-decoration-none">Quản lý</a>
            </div>
            <div class="p-3">
                @forelse($topBooks as $b)
                    @php
                        $img = $b->link_images
                            ? (str_starts_with($b->link_images, 'http') ? $b->link_images : asset($b->link_images))
                            : asset('images/no-image.jpg');
                    @endphp
                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                        <img src="{{ $img }}" alt="{{ $b->title }}"
                             style="width: 44px; height: 58px; object-fit: contain;" class="rounded border bg-light p-1">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $b->title }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                {{ number_format($b->price, 0, ',', '.') }} đ
                            </div>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                            {{ $b->sold_quantity ?? 0 }} bán
                        </span>
                    </div>
                @empty
                    <p class="text-muted small text-center py-3 mb-0">Chưa có dữ liệu sách.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
