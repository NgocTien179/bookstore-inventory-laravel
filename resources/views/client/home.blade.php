@extends('layouts.client')

@section('content')

{{-- Header + Quick Filters --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <h2 class="fw-bold mb-1" style="font-size: 1.55rem; letter-spacing: -0.02em;">
            {{ $category_name }}
        </h2>
        <p class="text-muted small mb-0">
            Khám phá {{ $books->total() }} đầu sách đang có tại cửa hàng
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ url('/') }}"
           class="filter-pill {{ !request('view') && !request('category') && !request('keyword') ? 'active' : '' }}">
            Tất cả
        </a>
        <a href="{{ url('/?view=best_seller') }}"
           class="filter-pill {{ request('view') === 'best_seller' ? 'active' : '' }}">
            <i class="fas fa-fire"></i> Bán chạy
        </a>
        <a href="{{ url('/?view=new') }}"
           class="filter-pill {{ request('view') === 'new' ? 'active' : '' }}">
            <i class="fas fa-clock"></i> Mới nhất
        </a>
    </div>
</div>

{{-- Books Grid --}}
<div class="row g-4">
@forelse($books as $book)
    @php
        $gia_goc = $book->price;
        $giam = $book->discount ?? 0;
        $gia_moi = $gia_goc * (100 - $giam) / 100;
        $imgSrc = $book->link_images
            ? (str_starts_with($book->link_images, 'http') ? $book->link_images : asset($book->link_images))
            : asset('images/no-image.jpg');
        $stock = $book->stock ?? 10;
    @endphp

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
        <div class="book-card">
            <div class="book-cover-wrap">
                @if($giam > 0)
                    <span class="book-discount-badge">-{{ $giam }}%</span>
                @endif

                @auth
                    <a href="{{ route('wishlist.toggle', ['book_id' => $book->book_id]) }}"
                       class="book-wishlist-btn" title="Thêm vào yêu thích">
                        <i class="far fa-heart"></i>
                    </a>
                @endauth

                <a href="{{ url('/books/' . $book->book_id) }}" class="d-flex align-items-center justify-content-center w-100 h-100">
                    <img src="{{ $imgSrc }}" alt="{{ $book->title ?? $book->name }}" loading="lazy">
                </a>

                {{-- Hover Quick Actions (Phương Nam style) --}}
                <div class="book-quick-actions">
                    <button type="button"
                            class="btn-quick-action"
                            onclick="openQuickView(this)"
                            data-id="{{ $book->book_id }}"
                            data-title="{{ $book->title ?? $book->name }}"
                            data-author="{{ $book->author ?? '' }}"
                            data-category="{{ $book->category_name ?? '' }}"
                            data-price="{{ $gia_goc }}"
                            data-discount="{{ $giam }}"
                            data-sold="{{ $book->sold_quantity ?? 0 }}"
                            data-stock="{{ $stock }}"
                            data-image="{{ $imgSrc }}"
                            data-description="{{ \Illuminate\Support\Str::limit($book->description ?? '', 220) }}"
                            data-url="{{ url('/books/' . $book->book_id) }}"
                            data-wishlist-url="{{ route('wishlist.toggle', ['book_id' => $book->book_id]) }}">
                        <i class="fas fa-eye"></i> Xem nhanh
                    </button>
                </div>
            </div>

            <div class="book-body">
                <a href="{{ url('/books/' . $book->book_id) }}" class="book-title">
                    {{ $book->title ?? $book->name }}
                </a>

                <div class="book-author">
                    {{ $book->author ?: 'Nhiều tác giả' }}
                </div>

                <div class="mt-auto">
                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <span class="book-price-now">{{ number_format($gia_moi, 0, ',', '.') }} đ</span>
                        @if($giam > 0)
                            <span class="book-price-old">{{ number_format($gia_goc, 0, ',', '.') }} đ</span>
                        @endif
                    </div>

                    <div class="book-meta-row">
                        <span><i class="fas fa-shopping-bag me-1"></i>Đã bán {{ $book->sold_quantity ?? 0 }}</span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ url('/books/' . $book->book_id) }}"
                           class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 fw-semibold">
                            Chi tiết
                        </a>
                        @auth
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->book_id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3" title="Thêm vào giỏ">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="bg-white rounded-4 border p-5 text-center">
            <i class="fas fa-book-open fa-3x text-muted opacity-50 mb-3"></i>
            <h5 class="fw-semibold text-dark">Không tìm thấy cuốn sách nào</h5>
            <p class="text-muted small mb-3">Thử tìm với từ khóa khác hoặc xem tất cả sách tại cửa hàng.</p>
            <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4">Xem tất cả sách</a>
        </div>
    </div>
@endforelse
</div>

{{-- Pagination --}}
{{ $books->links('vendor.pagination.bookstore') }}

{{-- Quick View Modal --}}
@include('client.partials.quick-view-modal')

@endsection
