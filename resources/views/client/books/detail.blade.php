@extends('layouts.client')

@section('title', ($book->title ?? 'Chi tiết sách') . ' — Book Store')

@section('content')
@php
    $gia_goc = $book->price;
    $giam = $book->discount ?? 0;
    $gia_moi = $gia_goc * (100 - $giam) / 100;
    $tiet_kiem = $gia_goc - $gia_moi;
    $stock = $book->stock ?? 0;
    $imgSrc = $book->link_images
        ? (str_starts_with($book->link_images, 'http') ? $book->link_images : asset($book->link_images))
        : asset('images/no-image.jpg');
@endphp

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Trang chủ</a></li>
        @if(!empty($book->category_name))
            <li class="breadcrumb-item">
                <a href="/?category={{ $book->category_id }}" class="text-decoration-none">{{ $book->category_name }}</a>
            </li>
        @endif
        <li class="breadcrumb-item active text-truncate" style="max-width: 320px;" aria-current="page">{{ $book->title }}</li>
    </ol>
</nav>

{{-- Main Product Card --}}
<div class="bg-white rounded-4 border p-4 p-lg-5 shadow-sm mb-4">
    <div class="row g-4 g-lg-5 align-items-start">

        {{-- IMAGE COLUMN --}}
        <div class="col-lg-5">
            <div class="rounded-4 p-4 text-center position-relative"
                 style="background: #f4f4f1; min-height: 400px; display: flex; align-items: center; justify-content: center; cursor: zoom-in;"
                 data-bs-toggle="modal" data-bs-target="#zoomImageModal" title="Bấm để phóng to ảnh">
                @if($giam > 0)
                    <span class="book-discount-badge" style="font-size: 0.85rem; padding: 5px 12px;">-{{ $giam }}%</span>
                @endif

                <img src="{{ $imgSrc }}"
                     alt="{{ $book->title }}"
                     class="img-fluid"
                     style="max-height: 360px; object-fit: contain; filter: drop-shadow(0 10px 22px rgba(15, 23, 42, 0.14));">

                <span class="position-absolute bottom-0 end-0 m-3 badge bg-white text-dark border shadow-sm fw-normal">
                    <i class="fas fa-search-plus me-1 text-primary"></i>Phóng to
                </span>
            </div>
        </div>

        {{-- INFO & ACTIONS COLUMN --}}
        <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                @if(!empty($book->category_name))
                    <a href="/?category={{ $book->category_id }}" class="badge bg-light text-primary border text-decoration-none px-3 py-2 rounded-pill">
                        {{ $book->category_name }}
                    </a>
                @endif
                <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">
                    Mã SP: #SP{{ str_pad((string) $book->book_id, 4, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            <h1 class="fw-bold mb-2" style="font-size: 1.7rem; line-height: 1.3; letter-spacing: -0.02em;">
                {{ $book->title }}
            </h1>

            <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-3">
                <span>Tác giả: <strong class="text-dark">{{ $book->author ?? 'Đang cập nhật' }}</strong></span>
                <span>•</span>
                <span class="text-warning">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= round($avg_rating ?? 0) ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                    <strong class="text-dark ms-1">{{ $avg_rating ?? 0 }}</strong>
                    <a href="#reviews-tab-pane" onclick="switchToReviewsTab()" class="text-muted text-decoration-none">({{ $total_reviews ?? 0 }} đánh giá)</a>
                </span>
                <span>•</span>
                <span>Đã bán: <strong class="text-dark">{{ $book->sold_quantity ?? 0 }}</strong></span>
            </div>

            {{-- PRICE BOX --}}
            <div class="rounded-3 p-3 p-md-4 mb-4" style="background: #fef2f2; border: 1px solid #fee2e2;">
                <div class="d-flex align-items-baseline flex-wrap gap-3">
                    <span class="fw-bold text-danger" style="font-size: 1.9rem;">
                        {{ number_format($gia_moi, 0, ',', '.') }} đ
                    </span>
                    @if($giam > 0)
                        <span class="text-muted text-decoration-line-through fs-6">
                            {{ number_format($gia_goc, 0, ',', '.') }} đ
                        </span>
                        <span class="badge bg-danger rounded-pill px-2 py-1">
                            Tiết kiệm {{ number_format($tiet_kiem, 0, ',', '.') }} đ (-{{ $giam }}%)
                        </span>
                    @endif
                </div>
                <div class="mt-2 small">
                    Tình trạng:
                    @if($stock > 0)
                        <span class="text-success fw-semibold">
                            <i class="fas fa-check-circle me-1"></i>Còn hàng ({{ $stock }} sản phẩm)
                        </span>
                    @else
                        <span class="text-secondary fw-semibold">
                            <i class="fas fa-times-circle me-1"></i>Tạm hết hàng
                        </span>
                    @endif
                </div>
            </div>

            {{-- PURCHASE ACTIONS --}}
            @auth
                @if($stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" id="detailPurchaseForm">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->book_id }}">
                        <input type="hidden" name="buy_now" id="detailBuyNow" value="0">

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="fw-semibold text-muted small">Số lượng:</span>
                            <div class="qty-stepper">
                                <button type="button" onclick="detailStepQty(-1)">−</button>
                                <input type="number" name="quantity" id="detailQty" value="1" min="1" max="{{ $stock }}">
                                <button type="button" onclick="detailStepQty(1)">+</button>
                            </div>
                            <span class="text-muted small">{{ $stock }} sản phẩm có sẵn</span>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <button type="submit"
                                        onclick="document.getElementById('detailBuyNow').value='0'"
                                        class="btn btn-outline-primary btn-lg rounded-pill w-100 fw-semibold fs-6 py-2">
                                    <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ hàng
                                </button>
                            </div>
                            <div class="col-sm-6">
                                <button type="submit"
                                        onclick="document.getElementById('detailBuyNow').value='1'"
                                        class="btn btn-danger btn-lg rounded-pill w-100 fw-semibold fs-6 py-2 shadow-sm">
                                    <i class="fas fa-bolt me-2"></i>Mua ngay
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <button class="btn btn-secondary btn-lg rounded-pill w-100 mb-3" disabled>
                        Sản phẩm hiện đang hết hàng
                    </button>
                @endif
            @else
                <div class="d-grid gap-2 mb-3">
                    <a href="{{ route('login', ['msg' => 'require']) }}" class="btn btn-primary btn-lg rounded-pill fw-semibold fs-6 py-2">
                        <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để mua hàng
                    </a>
                </div>
            @endauth

            {{-- SECONDARY ACTIONS (Wishlist + Share + Back) --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                @auth
                    <a href="{{ route('wishlist.toggle', ['book_id' => $book->book_id]) }}"
                       class="btn btn-sm rounded-pill px-3 {{ !empty($isWishlisted) ? 'btn-danger' : 'btn-outline-danger' }}">
                        <i class="{{ !empty($isWishlisted) ? 'fas' : 'far' }} fa-heart me-1"></i>
                        {{ !empty($isWishlisted) ? 'Đã yêu thích' : 'Yêu thích' }}
                    </a>
                @endauth

                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="copyBookLink(this)">
                    <i class="fas fa-share-alt me-1"></i> Chia sẻ liên kết
                </button>

                <a href="{{ url('/') }}" class="btn btn-sm btn-light border rounded-pill px-3 ms-auto">
                    <i class="fas fa-arrow-left me-1"></i> Tiếp tục xem sách
                </a>
            </div>

            {{-- BOOKSTORE POLICY STRIP --}}
            <div class="row g-2 pt-3 border-top small text-muted">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-truck text-primary fs-5"></i>
                    <span>Giao hàng nhanh toàn quốc</span>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-undo-alt text-primary fs-5"></i>
                    <span>Đổi trả miễn phí 7 ngày</span>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-shield-alt text-primary fs-5"></i>
                    <span>Sách chính hãng 100%</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- DETAIL TABS: Description & Reviews --}}
<div class="bg-white rounded-4 border p-4 shadow-sm mb-4">
    <ul class="nav nav-tabs border-bottom mb-4" id="bookDetailTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-tab-pane" type="button" role="tab">
                <i class="fas fa-align-left me-2"></i>Giới thiệu sản phẩm
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-tab-pane" type="button" role="tab">
                <i class="fas fa-star me-2 text-warning"></i>Đánh giá & Nhận xét ({{ $total_reviews ?? 0 }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- TAB 1: Description & Specs --}}
        <div class="tab-pane fade show active" id="desc-tab-pane" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-3">Mô tả nội dung</h5>
                    <div class="text-secondary" style="line-height: 1.75; white-space: pre-line;">
                        {{ $book->description ?: 'Nội dung giới thiệu cho cuốn sách này đang được cập nhật.' }}
                    </div>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Thông tin chi tiết</h5>
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr>
                                <th class="bg-light text-muted w-40">Mã sản phẩm</th>
                                <td>#SP{{ str_pad((string) $book->book_id, 4, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Tác giả</th>
                                <td>{{ $book->author ?? 'Đang cập nhật' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Danh mục</th>
                                <td>{{ $book->category_name ?? 'Chưa phân loại' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Đã bán</th>
                                <td>{{ $book->sold_quantity ?? 0 }} cuốn</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Tình trạng</th>
                                <td>{{ $stock > 0 ? 'Còn hàng' : 'Hết hàng' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 2: Reviews + Submit Form --}}
        <div class="tab-pane fade" id="reviews-tab-pane" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="p-4 rounded-3 bg-light border">
                        <h6 class="fw-bold mb-3">Viết đánh giá của bạn</h6>
                        @auth
                            <form action="{{ route('books.review', $book->book_id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Chọn số sao</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5" selected>★★★★★ (5/5 - Rất hài lòng)</option>
                                        <option value="4">★★★★☆ (4/5 - Hài lòng)</option>
                                        <option value="3">★★★☆☆ (3/5 - Bình thường)</option>
                                        <option value="2">★★☆☆☆ (2/5 - Chưa tốt)</option>
                                        <option value="1">★☆☆☆☆ (1/5 - Không hài lòng)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nhận xét</label>
                                    <textarea name="comment" rows="3" class="form-control" required
                                              placeholder="Chia sẻ cảm nhận của bạn về cuốn sách này..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                    <i class="fas fa-paper-plane me-1"></i> Gửi đánh giá
                                </button>
                            </form>
                        @else
                            <p class="text-muted small mb-3">Vui lòng đăng nhập để gửi đánh giá cho cuốn sách này.</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Đăng nhập ngay</a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-7">
                    <h6 class="fw-bold mb-3">Nhận xét từ độc giả ({{ $total_reviews ?? 0 }})</h6>
                    @forelse($reviews as $rev)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $rev->fullname ?? $rev->username }}</strong>
                                <span class="text-warning small">{{ str_repeat('★', (int) $rev->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $rev->rating)) }}</span>
                            </div>
                            <p class="mb-1 text-secondary">{{ $rev->comment }}</p>
                            <small class="text-muted">{{ $rev->created_at }}</small>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Chưa có đánh giá nào cho cuốn sách này. Hãy là người đầu tiên nhận xét!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- RELATED BOOKS --}}
@if(isset($relatedBooks) && count($relatedBooks) > 0)
    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Sách cùng danh mục</h4>
            @if(!empty($book->category_id))
                <a href="/?category={{ $book->category_id }}" class="text-primary small fw-semibold text-decoration-none">
                    Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
                </a>
            @endif
        </div>
        <div class="row g-4">
            @foreach($relatedBooks as $rel)
                @php
                    $relPrice = $rel->price * (100 - ($rel->discount ?? 0)) / 100;
                    $relImg = $rel->link_images
                        ? (str_starts_with($rel->link_images, 'http') ? $rel->link_images : asset($rel->link_images))
                        : asset('images/no-image.jpg');
                @endphp
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="book-card">
                        <div class="book-cover-wrap">
                            @if(($rel->discount ?? 0) > 0)
                                <span class="book-discount-badge">-{{ $rel->discount }}%</span>
                            @endif
                            <a href="{{ url('/books/' . $rel->book_id) }}" class="d-flex align-items-center justify-content-center w-100 h-100">
                                <img src="{{ $relImg }}" alt="{{ $rel->title }}" loading="lazy">
                            </a>
                        </div>
                        <div class="book-body">
                            <a href="{{ url('/books/' . $rel->book_id) }}" class="book-title">{{ $rel->title }}</a>
                            <div class="book-author">{{ $rel->author ?: 'Nhiều tác giả' }}</div>
                            <div class="mt-auto">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span class="book-price-now">{{ number_format($relPrice, 0, ',', '.') }} đ</span>
                                    @if(($rel->discount ?? 0) > 0)
                                        <span class="book-price-old">{{ number_format($rel->price, 0, ',', '.') }} đ</span>
                                    @endif
                                </div>
                                <a href="{{ url('/books/' . $rel->book_id) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold">
                                    Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Lightbox Zoom Modal --}}
<div class="modal fade" id="zoomImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 shadow-none text-center">
            <div class="position-relative d-inline-block mx-auto">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" data-bs-dismiss="modal" aria-label="Đóng"></button>
                <img src="{{ $imgSrc }}" alt="{{ $book->title }}" class="img-fluid rounded-3 shadow-lg" style="max-height: 85vh;">
            </div>
        </div>
    </div>
</div>

<script>
function detailStepQty(delta) {
    const input = document.getElementById('detailQty');
    if (!input) return;
    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '999', 10);
    let val = parseInt(input.value || '1', 10) + delta;
    if (val < min) val = min;
    if (val > max) val = max;
    input.value = val;
}

function copyBookLink(btn) {
    const url = window.location.href;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            const oldHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check me-1 text-success"></i> Đã sao chép!';
            setTimeout(() => { btn.innerHTML = oldHtml; }, 1800);
        });
    }
}

function switchToReviewsTab() {
    const tabBtn = document.getElementById('reviews-tab');
    if (tabBtn) {
        new bootstrap.Tab(tabBtn).show();
    }
}
</script>
@endsection
