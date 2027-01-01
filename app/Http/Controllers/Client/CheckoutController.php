<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index()
    {
        $user = Auth::user();
        $cart = DB::table('cart')->where('user_id', $user->user_id)->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $items = DB::table('cart_items as ci')
            ->join('books as b', 'ci.book_id', '=', 'b.book_id')
            ->where('ci.cart_id', $cart->cart_id)
            ->select('ci.cart_item_id', 'ci.book_id', 'ci.quantity', 'b.title', 'b.price', 'b.discount', 'b.link_images')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $subtotal = 0.0;
        foreach ($items as $item) {
            $item->unit_price = (float) $item->price * (100 - (float) ($item->discount ?? 0)) / 100;
            $item->line_total = $item->unit_price * (int) $item->quantity;
            $subtotal += $item->line_total;
        }

        $coupon = $this->orderService->resolveCoupon(session('coupon_code'));
        $discountAmount = $coupon ? $coupon->calculateDiscount($subtotal) : 0.0;
        $shippingFee = OrderService::DEFAULT_SHIPPING_FEE;
        $total = max(0, $subtotal - $discountAmount) + $shippingFee;

        $addresses = Address::where('user_id', $user->user_id)
            ->orderByDesc('is_default')
            ->orderByDesc('address_id')
            ->get();

        return view('client.checkout.index', compact(
            'user',
            'items',
            'subtotal',
            'coupon',
            'discountAmount',
            'shippingFee',
            'total',
            'addresses'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = DB::table('cart')->where('user_id', $user->user_id)->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống!');
        }

        $items = DB::table('cart_items as ci')
            ->join('books as b', 'ci.book_id', '=', 'b.book_id')
            ->where('ci.cart_id', $cart->cart_id)
            ->select('ci.book_id', 'ci.quantity', 'b.title', 'b.price', 'b.discount')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống!');
        }

        $fullname = $request->input('fullname', $user->fullname);
        $phone = $request->input('phone', $user->phone);
        $shippingAddress = '';

        $addressId = $request->input('address_id');
        if (!empty($addressId) && $addressId !== 'new') {
            $addr = Address::where('address_id', (int) $addressId)
                ->where('user_id', $user->user_id)
                ->first();
            if ($addr) {
                $fullname = $addr->fullname;
                $phone = $addr->phone;
                $shippingAddress = $addr->full_address;
            }
        } else {
            $street = trim((string) $request->input('street', ''));
            $ward = trim((string) $request->input('ward', ''));
            $city = trim((string) $request->input('city', ''));

            if ($city === '' || $ward === '' || $street === '') {
                return back()->with('error', 'Vui lòng chọn Tỉnh/Thành phố, Phường/Xã và nhập Số nhà, khu phố!')->withInput();
            }

            $shippingAddress = implode(', ', [$street, $ward, $city]);
        }

        if (empty($shippingAddress)) {
            return back()->with('error', 'Vui lòng chọn hoặc nhập địa chỉ giao hàng!')->withInput();
        }

        $paymentMethod = (string) $request->input('payment_method', 'COD');
        $isBankingPaid = ($paymentMethod === 'Banking') && $request->boolean('banking_paid');

        if ($paymentMethod === 'Banking' && !$isBankingPaid) {
            return back()->with('error', 'Vui lòng quét mã QR Vietcombank và bấm "Xác nhận đã thanh toán" trước khi đặt hàng!')->withInput();
        }

        try {
            $order = $this->orderService->placeOrder(
                $user,
                (int) $cart->cart_id,
                $items,
                [
                    'fullname' => $fullname,
                    'phone' => $phone,
                    'shipping_address' => $shippingAddress,
                    'notes' => (string) $request->input('notes', ''),
                ],
                $paymentMethod,
                $isBankingPaid,
                session('coupon_code')
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        session()->forget('coupon_code');

        return redirect()->route('checkout.success', ['id' => $order->order_id]);
    }

    public function success($id)
    {
        $order = Order::where('order_id', (int) $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return redirect()->route('orders.index');
        }

        return view('client.checkout.success', compact('order'));
    }
}
