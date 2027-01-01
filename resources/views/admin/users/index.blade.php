@extends('layouts.admin')

@section('title', 'Quản lý Người dùng — BookStore Admin')
@section('page_title', 'Quản lý Người dùng')

@section('content')
<div class="admin-card overflow-hidden">
    <div class="p-4 border-bottom">
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2" style="max-width: 360px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm rounded-pill px-3"
                   placeholder="Tìm tên, username hoặc email...">
            <button class="btn btn-sm btn-outline-primary rounded-pill px-3">Tìm</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người dùng</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="text-muted fw-semibold">#{{ $u->user_id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $u->fullname ?: $u->username }}</div>
                            <small class="text-muted">{{ $u->username }}</small>
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge rounded-pill {{ in_array($u->role, ['Admin', 'Manager']) ? 'bg-primary' : 'bg-light text-dark border' }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ strtolower((string) $u->status) === 'active' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if(strtolower((string) $u->status) === 'active')
                                <a href="{{ route('admin.users.deactivate', $u->user_id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                    Khóa
                                </a>
                            @else
                                <a href="{{ route('admin.users.activate', $u->user_id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                    Kích hoạt
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{ $users->links('vendor.pagination.bookstore') }}
@endsection
