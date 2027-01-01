@extends('layouts.client')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
    <h2 class="fw-bold mb-0" style="font-size: 1.5rem;">Danh sách sách</h2>
    <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Về trang chủ</a>
</div>

<div class="row g-4">
@forelse($books as $book)
    @php
        $gia_goc = $book->price;
        $giam = $book->discount ?? 0;
        $gia_moi = $gia_goc * (100 - $giam) / 100;
        $imgSrc = $book->link_images
            ? (str_starts_with($book->link_images, 'http') ? $book->link_images : asset($book->link_images))
            : asset('images/no-image.jpg');
    @endphp

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
        <div class="book-card">
            <div class="book-cover-wrap">
                @if($giam > 0)
                    <span class="book-discount-badge">-{{ $giam }}%</span>
                @endif
                <a href="{{ url('/books/' . $book->book_id) }}" class="d-flex align-items-center justify-content-center w-100 h-100">
                    <img src="{{ $imgSrc }}" alt="{{ $book->title }}" loading="lazy">
                </a>
            </div>
            <div class="book-body">
                <a href="{{ url('/books/' . $book->book_id) }}" class="book-title">{{ $book->title }}</a>
                <div class="book-author">{{ $book->author ?: 'Nhiều tác giả' }}</div>
                <div class="mt-auto">
                    <div class="d-flex align-items-baseline gap-2 mb-3">
                        <span class="book-price-now">{{ number_format($gia_moi, 0, ',', '.') }} đ</span>
                        @if($giam > 0)
                            <span class="book-price-old">{{ number_format($gia_goc, 0, ',', '.') }} đ</span>
                        @endif
                    </div>
                    <a href="{{ url('/books/' . $book->book_id) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold">
                        Chi tiết
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5 text-muted">Không có sách</div>
@endforelse
</div>

@if($books instanceof \Illuminate\Pagination\AbstractPaginator)
    {{ $books->links('vendor.pagination.bookstore') }}
@endif

@endsection
