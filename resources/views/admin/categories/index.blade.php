@extends('layouts.admin')

@section('title', 'Quản lý Danh mục — BookStore Admin')
@section('page_title', 'Quản lý Danh mục')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-4">
            <h6 class="fw-bold mb-3">Thêm danh mục mới</h6>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tên danh mục</label>
                    <input type="text" name="category_name" class="form-control" required placeholder="VD: Tiểu thuyết, Kinh tế...">
                </div>
                <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                    <i class="fas fa-plus me-1"></i> Thêm danh mục
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th class="text-center">Số sách</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td class="text-muted fw-semibold">#{{ $cat->category_id }}</td>
                                <td>
                                    <form action="{{ route('admin.categories.update', $cat->category_id) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="text" name="category_name" value="{{ $cat->category_name }}" class="form-control form-control-sm">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3">Lưu</button>
                                    </form>
                                </td>
                                <td class="text-center"><span class="badge bg-light text-dark border">{{ $cat->books_count }}</span></td>
                                <td class="text-center">
                                    <form action="{{ route('admin.categories.destroy', $cat->category_id) }}" method="POST"
                                          onsubmit="return confirm('Xóa danh mục này?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
