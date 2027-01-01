@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá — BookStore Admin')
@section('page_title', 'Quản lý Đánh giá')

@section('content')
<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Độc giả</th>
                    <th>Sách</th>
                    <th>Đánh giá</th>
                    <th>Nội dung</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $rev)
                    <tr>
                        <td class="text-muted fw-semibold">#{{ $rev->review_id }}</td>
                        <td class="fw-semibold">{{ $rev->fullname ?? $rev->username ?? 'Ẩn danh' }}</td>
                        <td class="small">{{ $rev->book_title ?? ('Sách #' . $rev->book_id) }}</td>
                        <td class="text-warning">{{ str_repeat('★', (int) $rev->rating) }}</td>
                        <td class="small text-secondary" style="max-width: 300px;">{{ $rev->comment }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.reviews.destroy', $rev->review_id) }}" method="POST"
                                  onsubmit="return confirm('Xóa đánh giá này?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có đánh giá nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $reviews->links('vendor.pagination.bookstore') }}
@endsection
