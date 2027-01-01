@props(['status'])

@php
    $key = strtolower(trim((string) $status));
    $map = [
        'pending'    => ['label' => 'Chờ xác nhận',       'class' => 'bg-warning text-dark', 'icon' => 'fa-clock'],
        'confirmed'  => ['label' => 'Đã xác nhận',        'class' => 'bg-info text-dark',    'icon' => 'fa-check'],
        'processing' => ['label' => 'Đang chuẩn bị hàng', 'class' => 'bg-info text-dark',    'icon' => 'fa-box-open'],
        'shipped'    => ['label' => 'Đang giao hàng',     'class' => 'bg-primary',           'icon' => 'fa-truck'],
        'shipping'   => ['label' => 'Đang giao hàng',     'class' => 'bg-primary',           'icon' => 'fa-truck'],
        'delivered'  => ['label' => 'Đã giao hàng',       'class' => 'bg-success',           'icon' => 'fa-check-circle'],
        'completed'  => ['label' => 'Hoàn thành',         'class' => 'bg-success',           'icon' => 'fa-check-circle'],
        'cancelled'  => ['label' => 'Đã hủy',             'class' => 'bg-danger',            'icon' => 'fa-times-circle'],
        'canceled'   => ['label' => 'Đã hủy',             'class' => 'bg-danger',            'icon' => 'fa-times-circle'],
    ];
    $info = $map[$key] ?? ['label' => ucfirst($key ?: 'Không xác định'), 'class' => 'bg-secondary', 'icon' => 'fa-info-circle'];
@endphp

<span class="badge rounded-pill px-3 py-2 fw-semibold {{ $info['class'] }}">
    <i class="fas {{ $info['icon'] }} me-1"></i>{{ $info['label'] }}
</span>
