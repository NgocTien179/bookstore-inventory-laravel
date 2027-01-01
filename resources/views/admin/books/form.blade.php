@extends('layouts.admin')

@section('title', ($book ? 'Chỉnh sửa sách' : 'Thêm sách mới') . ' — BookStore Admin')
@section('page_title', $book ? 'Chỉnh sửa sách #' . $book->book_id : 'Thêm sách mới')

@section('content')
<div class="admin-card p-4" style="max-width: 820px;">
    <form method="POST" action="{{ $book ? route('admin.books.update', $book->book_id) : route('admin.books.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Tên sách *</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title', $book->title ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Danh mục *</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category_id }}" {{ old('category_id', $book->category_id ?? '') == $cat->category_id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Tác giả</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author ?? '') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Giá gốc (đ) *</label>
                <input type="number" name="price" class="form-control" required min="0" value="{{ old('price', $book->price ?? 0) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Giảm (%)</label>
                <input type="number" name="discount" class="form-control" min="0" max="100" value="{{ old('discount', $book->discount ?? 0) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Tồn kho</label>
                <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $book->stock ?? 10) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Link ảnh bìa (URL)</label>
                <input type="text" name="link_images" class="form-control" value="{{ old('link_images', $book->link_images ?? '') }}" placeholder="https://...">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Mô tả sách</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $book->description ?? '') }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                <i class="fas fa-save me-1"></i> {{ $book ? 'Lưu thay đổi' : 'Thêm sách' }}
            </button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Hủy</a>
        </div>
    </form>
</div>
@endsection
