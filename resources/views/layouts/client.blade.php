<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Book Store — Nhà sách trực tuyến')</title>

    <!-- Google Fonts: Be Vietnam Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bs-primary: #4f46e5;
            --bs-primary-rgb: 79, 70, 229;
            --brand-dark: #0f172a;
            --brand-primary: #4f46e5;
            --brand-primary-hover: #4338ca;
            --brand-accent: #ef4444;
            --surface-bg: #f8f7f4;
            --surface-card: #ffffff;
            --border-subtle: #e9e7e0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--surface-bg);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 76px;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .store-navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            padding: 12px 0;
        }

        .store-navbar .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--brand-dark);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
        }

        .store-navbar .nav-link {
            color: var(--text-main);
            font-weight: 500;
            font-size: 0.92rem;
            padding: 8px 13px !important;
            border-radius: 10px;
            transition: all 0.18s ease;
        }

        .store-navbar .nav-link:hover,
        .store-navbar .nav-link.active {
            color: var(--brand-primary);
            background-color: #eef2ff;
        }

        .search-bar-wrap {
            position: relative;
            width: 260px;
        }

        .search-bar-wrap input {
            width: 100%;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 8px 40px 8px 16px;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .search-bar-wrap input:focus {
            outline: none;
            background: #fff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .search-bar-wrap button {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: var(--brand-primary);
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: background 0.18s ease;
        }

        .search-bar-wrap button:hover {
            background: var(--brand-primary-hover);
        }

        .dropdown-menu {
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.1);
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-main);
        }

        .dropdown-item:hover {
            background-color: #eef2ff;
            color: var(--brand-primary);
        }

        /* Book Cards */
        .book-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
            border-color: #d8d5cc;
        }

        .book-cover-wrap {
            background: #f4f4f1;
            padding: 18px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover-wrap img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
            filter: drop-shadow(0 6px 12px rgba(15, 23, 42, 0.12));
        }

        .book-card:hover .book-cover-wrap img {
            transform: scale(1.04);
        }

        .book-discount-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--brand-accent);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            letter-spacing: 0.02em;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.28);
        }

        .book-wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
            transition: all 0.2s ease;
        }

        .book-wishlist-btn:hover {
            background: #ef4444;
            color: #fff;
            transform: scale(1.08);
        }

        /* Quick Action Bar on Book Cover Hover (Phương Nam style) */
        .book-quick-actions {
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 12px;
            display: flex;
            justify-content: center;
            gap: 8px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.22s ease;
            z-index: 5;
        }

        .book-card:hover .book-quick-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-quick-action {
            background: rgba(15, 23, 42, 0.88);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            backdrop-filter: blur(6px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.22);
            transition: all 0.18s ease;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-quick-action:hover {
            background: var(--brand-primary);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Quantity Stepper */
        .qty-stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .qty-stepper button {
            width: 38px;
            height: 38px;
            border: none;
            background: #f8fafc;
            color: var(--brand-dark);
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .qty-stepper button:hover {
            background: #eef2ff;
            color: var(--brand-primary);
        }

        .qty-stepper input {
            width: 52px;
            height: 38px;
            border: none;
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            text-align: center;
            font-weight: 600;
            font-size: 0.92rem;
        }

        .qty-stepper input:focus {
            outline: none;
        }

        /* Auth inline messages & error messages */
        .auth-inline-msg {
            font-size: 0.75rem;
            line-height: 1.4;
            color: #dc2626 !important;
            margin-top: 4px;
        }

        .auth-form .invalid-feedback {
            font-size: 0.75rem;
            color: #dc2626;
        }

        .book-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .book-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--brand-dark);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.66rem;
            margin-bottom: 4px;
            text-decoration: none;
        }

        .book-title:hover {
            color: var(--brand-primary);
        }

        .book-author {
            font-size: 0.8rem;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 10px;
        }

        .book-price-now {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--brand-accent);
        }

        .book-price-old {
            font-size: 0.8rem;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .book-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-top: 6px;
            margin-bottom: 12px;
        }

        /* Filter Pills */
        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--text-main);
            background: #fff;
            border: 1px solid var(--border-subtle);
            transition: all 0.18s ease;
        }

        .filter-pill:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .filter-pill.active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        /* Custom Pagination */
        .bookstore-pagination {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-top: 36px;
            margin-bottom: 16px;
        }

        .bookstore-pagination-list {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            padding: 6px;
            margin: 0;
            background: #fff;
            border: 1px solid var(--border-subtle);
            border-radius: 999px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            flex-wrap: wrap;
            justify-content: center;
        }

        .bookstore-page-link {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-main);
            text-decoration: none;
            transition: all 0.18s ease;
            border: none;
            background: transparent;
        }

        a.bookstore-page-link:hover {
            background: #eef2ff;
            color: var(--brand-primary);
        }

        .bookstore-page-link.is-active {
            background: var(--brand-primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .bookstore-page-link.is-disabled {
            color: #cbd5e1;
            cursor: not-allowed;
            pointer-events: none;
        }

        .bookstore-page-dots {
            color: #94a3b8;
            padding: 0 6px;
            font-weight: 600;
            user-select: none;
        }

        .bookstore-pagination-info {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* Primary Button override */
        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .btn-primary:hover {
            background-color: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
        }

        /* Footer */
        .store-footer {
            background: var(--brand-dark);
            color: #cbd5e1;
            margin-top: auto;
            padding: 44px 0 24px;
            font-size: 0.9rem;
        }

        .store-footer h6 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .store-footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.18s ease;
        }

        .store-footer a:hover {
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .search-bar-wrap {
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>

<body>

<!-- ================= HEADER ================= -->
<nav class="navbar navbar-expand-lg store-navbar fixed-top">
<div class="container">

    <a class="navbar-brand" href="/">
        <span class="brand-logo-icon"><i class="fas fa-book-open"></i></span>
        <span>Book Store</span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <!-- MENU -->
        <ul class="navbar-nav me-auto ms-lg-3 gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('/') && !request('view') && !request('category') ? 'active' : '' }}" href="/">
                    Trang chủ
                </a>
            </li>

            <!-- DANH MỤC -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request('category') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                    Danh mục
                </a>

                <ul class="dropdown-menu">
                    @foreach(\Illuminate\Support\Facades\DB::table('categories')->get() as $cat)
                        <li>
                            <a class="dropdown-item" href="/?category={{ $cat->category_id }}">
                                {{ $cat->category_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request('view') === 'best_seller' ? 'active' : '' }}" href="/?view=best_seller">
                    <i class="fas fa-fire text-danger me-1"></i>Bán chạy
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request('view') === 'new' ? 'active' : '' }}" href="/?view=new">
                    <i class="fas fa-sparkles text-primary me-1"></i>Mới nhất
                </a>
            </li>
        </ul>

        <!-- SEARCH -->
        <form class="search-bar-wrap me-lg-3" method="GET" action="/">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm tên sách, tác giả...">
            <button type="submit" aria-label="Tìm kiếm">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <!-- USER -->
        <ul class="navbar-nav align-items-lg-center gap-1">
        @auth
            @php
                $cartCount = \Illuminate\Support\Facades\DB::table('cart_items as ci')
                    ->join('cart as c', 'ci.cart_id', '=', 'c.cart_id')
                    ->where('c.user_id', Auth::id())
                    ->sum('ci.quantity');
            @endphp
            <li class="nav-item">
                <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                    <i class="fas fa-shopping-bag me-1"></i>Giỏ hàng
                    @if($cartCount > 0)
                        <span class="badge bg-danger rounded-pill ms-1">{{ $cartCount }}</span>
                    @endif
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fs-5 text-primary"></i>
                    <span>{{ Auth::user()->fullname ?? Auth::user()->username }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    @if(in_array(Auth::user()->role, ['Admin','Manager']))
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-cogs me-2 text-primary"></i>Quản trị
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                    @endif

                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user me-2 text-muted"></i>Hồ sơ</a></li>
                    <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fas fa-box me-2 text-muted"></i>Đơn hàng</a></li>
                    <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="fas fa-heart me-2 text-danger"></i>Yêu thích</a></li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" href="{{ route('register') }}">Đăng ký</a>
            </li>
        @endauth
        </ul>

    </div>
</div>
</nav>

<!-- ================= CONTENT ================= -->
<main class="flex-fill">
<div class="container py-4">

    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')

</div>
</main>

<!-- ================= FOOTER ================= -->
<footer class="store-footer">
<div class="container">
    <div class="row g-4">
        <div class="col-md-5">
            <h6 class="d-flex align-items-center gap-2">
                <i class="fas fa-book-open text-primary"></i> Book Store
            </h6>
            <p class="text-secondary mb-0">
                Không gian sách trực tuyến với hàng trăm đầu sách chọn lọc, giao hàng nhanh chóng trên toàn quốc.
            </p>
        </div>

        <div class="col-md-3">
            <h6>Khám phá</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                <li><a href="/">Trang chủ</a></li>
                <li><a href="/?view=best_seller">Sách bán chạy</a></li>
                <li><a href="/?view=new">Sách mới phát hành</a></li>
            </ul>
        </div>

        <div class="col-md-4">
            <h6>Liên hệ</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0 text-secondary">
                <li><i class="fas fa-map-marker-alt me-2 text-primary"></i>TP. Hồ Chí Minh, Việt Nam</li>
                <li><i class="fas fa-phone me-2 text-primary"></i>0901 234 567</li>
            </ul>
        </div>
    </div>

    <hr class="border-secondary opacity-25 my-4">

    <div class="text-center text-secondary small">
        © {{ date('Y') }} Book Store. All rights reserved.
    </div>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
