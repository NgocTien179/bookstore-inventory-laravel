{{-- Modal Xem Nhanh (Quick View) kiểu Nhà Sách Phương Nam --}}
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-bottom bg-light py-3 px-4">
                <h6 class="modal-title fw-bold mb-0 text-dark">
                    <i class="fas fa-eye text-primary me-2"></i>Xem nhanh sản phẩm
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5 text-center">
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center position-relative"
                             style="background: #f4f4f1; min-height: 280px;">
                            <span id="qvDiscount" class="book-discount-badge d-none"></span>
                            <img id="qvImage" src="" alt="" class="img-fluid" style="max-height: 250px; object-fit: contain;">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <span id="qvCategory" class="badge bg-light text-primary border mb-2 d-none"></span>
                        <h4 id="qvTitle" class="fw-bold text-dark mb-1"></h4>
                        <p class="text-muted small mb-2">
                            Tác giả: <strong id="qvAuthor" class="text-dark"></strong>
                            &nbsp;•&nbsp;
                            Đã bán: <strong id="qvSold" class="text-dark"></strong>
                        </p>

                        <div class="p-3 rounded-3 mb-3" style="background: #fef2f2; border: 1px solid #fee2e2;">
                            <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                <span id="qvPriceNow" class="fs-4 fw-bold text-danger"></span>
                                <span id="qvPriceOld" class="text-muted text-decoration-line-through small d-none"></span>
                            </div>
                            <div class="small mt-1">
                                Tình trạng: <span id="qvStockBadge" class="badge"></span>
                            </div>
                        </div>

                        <p id="qvDesc" class="text-secondary small mb-3" style="max-height: 80px; overflow: hidden;"></p>

                        @auth
                            <form id="qvCartForm" action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" id="qvBookId" value="">
                                <input type="hidden" name="buy_now" id="qvBuyNow" value="0">

                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="small fw-semibold text-muted">Số lượng:</span>
                                    <div class="qty-stepper">
                                        <button type="button" onclick="qvStepQty(-1)">−</button>
                                        <input type="number" name="quantity" id="qvQty" value="1" min="1">
                                        <button type="button" onclick="qvStepQty(1)">+</button>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <button type="submit" id="qvAddBtn" onclick="document.getElementById('qvBuyNow').value='0'"
                                            class="btn btn-outline-primary rounded-pill px-4 fw-semibold flex-grow-1">
                                        <i class="fas fa-cart-plus me-1"></i> Thêm vào giỏ
                                    </button>
                                    <button type="submit" id="qvBuyBtn" onclick="document.getElementById('qvBuyNow').value='1'"
                                            class="btn btn-danger rounded-pill px-4 fw-semibold flex-grow-1">
                                        <i class="fas fa-bolt me-1"></i> Mua ngay
                                    </button>
                                </div>
                            </form>
                        @else
                            <a href="{{ route('login', ['msg' => 'require']) }}" class="btn btn-primary rounded-pill w-100 mb-3 fw-semibold">
                                <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập để mua hàng
                            </a>
                        @endauth

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <a id="qvDetailLink" href="#" class="text-primary fw-semibold small text-decoration-none">
                                Xem chi tiết đầy đủ <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                            @auth
                                <a id="qvWishlistLink" href="#" class="text-danger small text-decoration-none fw-semibold">
                                    <i class="far fa-heart me-1"></i>Yêu thích
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function formatVnd(num) {
    return new Intl.NumberFormat('vi-VN').format(Math.round(num)) + ' đ';
}

function qvStepQty(delta) {
    const input = document.getElementById('qvQty');
    if (!input) return;
    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '999', 10);
    let val = parseInt(input.value || '1', 10) + delta;
    if (val < min) val = min;
    if (val > max) val = max;
    input.value = val;
}

function openQuickView(btn) {
    const d = btn.dataset;
    const price = parseFloat(d.price || '0');
    const discount = parseFloat(d.discount || '0');
    const finalPrice = price * (100 - discount) / 100;
    const stock = parseInt(d.stock || '0', 10);

    document.getElementById('qvImage').src = d.image;
    document.getElementById('qvImage').alt = d.title;
    document.getElementById('qvTitle').textContent = d.title;
    document.getElementById('qvAuthor').textContent = d.author || 'Nhiều tác giả';
    document.getElementById('qvSold').textContent = d.sold || '0';
    document.getElementById('qvPriceNow').textContent = formatVnd(finalPrice);
    document.getElementById('qvDesc').textContent = d.description || 'Đang cập nhật mô tả sản phẩm...';
    document.getElementById('qvDetailLink').href = d.url;

    const catEl = document.getElementById('qvCategory');
    if (d.category) {
        catEl.textContent = d.category;
        catEl.classList.remove('d-none');
    } else {
        catEl.classList.add('d-none');
    }

    const discEl = document.getElementById('qvDiscount');
    const oldEl = document.getElementById('qvPriceOld');
    if (discount > 0) {
        discEl.textContent = '-' + discount + '%';
        discEl.classList.remove('d-none');
        oldEl.textContent = formatVnd(price);
        oldEl.classList.remove('d-none');
    } else {
        discEl.classList.add('d-none');
        oldEl.classList.add('d-none');
    }

    const stockBadge = document.getElementById('qvStockBadge');
    const addBtn = document.getElementById('qvAddBtn');
    const buyBtn = document.getElementById('qvBuyBtn');
    const qtyInput = document.getElementById('qvQty');

    if (stock > 0) {
        stockBadge.className = 'badge bg-success';
        stockBadge.textContent = 'Còn hàng (' + stock + ')';
        if (addBtn) addBtn.disabled = false;
        if (buyBtn) buyBtn.disabled = false;
        if (qtyInput) { qtyInput.value = 1; qtyInput.max = stock; }
    } else {
        stockBadge.className = 'badge bg-secondary';
        stockBadge.textContent = 'Hết hàng';
        if (addBtn) addBtn.disabled = true;
        if (buyBtn) buyBtn.disabled = true;
    }

    const bookIdEl = document.getElementById('qvBookId');
    if (bookIdEl) bookIdEl.value = d.id;

    const wishEl = document.getElementById('qvWishlistLink');
    if (wishEl) wishEl.href = d.wishlistUrl;

    const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    modal.show();
}
</script>
