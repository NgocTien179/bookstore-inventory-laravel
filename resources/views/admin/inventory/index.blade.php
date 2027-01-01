@extends('layouts.admin')

@section('title', 'Quản lý Kho hàng — BookStore Admin')
@section('page_title', 'Quản lý Kho hàng')

@section('content')
<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Sách</th>
                    <th>Trạng thái</th>
                    <th style="width: 240px;">Cập nhật tồn kho</th>
                    <th>Cập nhật lần cuối</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->title }}</div>
                            <small class="text-muted">{{ $item->author ?: 'Nhiều tác giả' }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $item->stock > 10 ? 'bg-success bg-opacity-10 text-success' : ($item->stock > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ $item->stock > 10 ? 'Còn nhiều' : ($item->stock > 0 ? 'Sắp hết' : 'Hết hàng') }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.inventory.update', $item->inventory_id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="stock" value="{{ $item->stock }}" min="0" class="form-control form-control-sm" style="width: 90px;">
                                <button class="btn btn-sm btn-primary rounded-pill px-3">Lưu</button>
                            </form>
                        </td>
                        <td class="small text-muted">{{ $item->last_updated }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{ $items->links('vendor.pagination.bookstore') }}
@endsection
