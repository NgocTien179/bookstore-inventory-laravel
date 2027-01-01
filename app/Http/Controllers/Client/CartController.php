<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function __construct(private OrderService $orderService) {}
    private function getOrCreateCartId(int $userId): int
    {
        $cart = DB::table('cart')->where('user_id', $userId)->first();
        if ($cart) {
            return (int) $cart->cart_id;
        }

        return (int) DB::table('cart')->insertGetId([
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function index()
    {
        $userId = Auth::id();
        $cartId = $this->getOrCreateCartId($userId);

        $items = DB::table('cart_items as ci')
            ->join('books as b', 'ci.book_id', '=', 'b.book_id')
            ->leftJoin('inventory as i', 'b.book_id', '=', 'i.book_id')
            ->where('ci.cart_id', $cartId)
            ->select(
                'ci.cart_item_id',
                'ci.book_id',
                'ci.quantity',
                'b.title',
                'b.price',
                'b.discount',
                'b.link_images',
                'i.stock'
            )
            ->orderByDesc('ci.cart_item_id')
            ->get();

        $subtotal = 0;
        foreach ($items as $item) {
            $unitPrice = $item->price * (100 - ($item->discount ?? 0)) / 100;
            $item->unit_price = $unitPrice;
            $item->line_total = $unitPrice * $item->quantity;
            $subtotal += $item->line_total;
        }

        $couponCode = session('coupon_code');
        $coupon = $this->orderService->resolveCoupon($couponCode);
        $discountAmount = $coupon ? $coupon->calculateDiscount($subtotal) : 0;

        return view('client.cart.index', compact('items', 'subtotal', 'coupon', 'discountAmount'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string|max:50']);
        $code = strtoupper(trim((string) $request->input('coupon_code')));
        $coupon = $this->orderService->resolveCoupon($code);

        if (!$coupon) {
            return redirect()->route('cart.index')->with('error', "Mã giảm giá \"{$code}\" không hợp lệ hoặc đã hết hạn.");
        }

        session(['coupon_code' => $coupon->code]);

        return redirect()->route('cart.index')->with('success', "Đã áp dụng mã giảm giá {$coupon->code}!");
    }

    public function add(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $userId = Auth::id();
        $bookId = (int) $request->input('book_id');
        $qty = max(1, (int) $request->input('quantity', 1));

        $book = DB::table('books')->where('book_id', $bookId)->first();
        if (!$book) {
            return back()->with('error', 'Không tìm thấy sách!');
        }

        $cartId = $this->getOrCreateCartId($userId);

        $existing = DB::table('cart_items')
            ->where('cart_id', $cartId)
            ->where('book_id', $bookId)
            ->first();

        if ($existing) {
            DB::table('cart_items')
                ->where('cart_item_id', $existing->cart_item_id)
                ->update(['quantity' => $existing->quantity + $qty]);
        } else {
            DB::table('cart_items')->insert([
                'cart_id' => $cartId,
                'book_id' => $bookId,
                'quantity' => $qty,
                'added_at' => now(),
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', 'Đã thêm "' . $book->title . '" vào giỏ hàng!');
    }

    public function addSet(Request $request)
    {
        $setId = (int) $request->input('set_id');
        $items = DB::table('book_set_items')->where('set_id', $setId)->get();
        if ($items->isEmpty()) {
            return back()->with('error', 'Bộ sách không có sản phẩm!');
        }

        $cartId = $this->getOrCreateCartId(Auth::id());
        foreach ($items as $item) {
            $existing = DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->where('book_id', $item->book_id)
                ->first();
            if ($existing) {
                DB::table('cart_items')
                    ->where('cart_item_id', $existing->cart_item_id)
                    ->update(['quantity' => $existing->quantity + 1]);
            } else {
                DB::table('cart_items')->insert([
                    'cart_id' => $cartId,
                    'book_id' => $item->book_id,
                    'quantity' => 1,
                    'added_at' => now(),
                ]);
            }
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm bộ sách vào giỏ hàng!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartId = $this->getOrCreateCartId(Auth::id());

        DB::table('cart_items')
            ->where('cart_item_id', (int) $request->input('cart_item_id'))
            ->where('cart_id', $cartId)
            ->update(['quantity' => max(1, (int) $request->input('quantity'))]);

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật số lượng!');
    }

    public function delete(Request $request)
    {
        $cartId = $this->getOrCreateCartId(Auth::id());

        DB::table('cart_items')
            ->where('cart_item_id', (int) $request->input('cart_item_id'))
            ->where('cart_id', $cartId)
            ->delete();

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function removeCoupon()
    {
        session()->forget(['coupon', 'coupon_code']);
        return redirect()->route('cart.index')->with('success', 'Đã gỡ mã giảm giá.');
    }
}
