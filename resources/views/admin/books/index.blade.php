@extends('layouts.admin')

@section('title', 'Quản lý Sách — BookStore Admin')
@section('page_title', 'Quản lý Sách')

@section('content')
<div class="admin-card overflow-hidden">
    <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <form method="GET" action="{{ route('admin.books.index') }}" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm rounded-pill px-3"
                   placeholder="Tìm tên sách hoặc tác giả...">
            <button class="btn btn-sm btn-outline-primary rounded-pill px-3">Tìm</button>
        </form>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
            <i class="fas fa-plus me-1"></i> Thêm sách mới
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sách</th>
                    <th>Danh mục</th>
                    <th class="text-end">Giá bán</th>
                    <th class="text-center">Tồn kho</th>
                    <th class="text-center">Đã bán</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    @php
                        $img = $book->link_images
                            ? (str_starts_with($book->link_images, 'http') ? $book->link_images : asset($book->link_images))
                            : asset('images/no-image.jpg');
                    @endphp
                    <tr>
                        <td class="text-muted fw-semibold">#{{ $book->book_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $img }}" alt="{{ $book->title }}" style="width: 40px; height: 54px; object-fit: contain;" class="rounded border bg-light p-1">
                                <div>
                                    <div class="fw-semibold">{{ $book->title }}</div>
                                    <small class="text-muted">{{ $book->author ?: 'Nhiều tác giả' }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $book->category_name ?? 'Chưa phân loại' }}</span></td>
                        <td class="text-end">
                            <div class="fw-bold text-danger">{{ number_format($book->price * (100 - ($book->discount ?? 0)) / 100, 0, ',', '.') }} đ</div>
                            @if(($book->discount ?? 0) > 0)
                                <small class="text-muted text-decoration-line-through">{{ number_format($book->price, 0, ',', '.') }} đ</small>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill {{ ($book->stock ?? 0) > 5 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ $book->stock ?? 0 }}
                            </span>
                        </td>
                        <td class="text-center fw-semibold">{{ $book->sold_quantity ?? 0 }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.books.edit', $book->book_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Sửa</a>
                                <form action="{{ route('admin.books.destroy', $book->book_id) }}" method="POST"
                                      onsubmit="return confirm('Xóa sách này?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy sách nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $books->links('vendor.pagination.bookstore') }}
@endsection
