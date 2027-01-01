<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderByDesc('order_id')
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('order_id', (int) $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            abort(404);
        }

        $items = DB::table('order_items as oi')
            ->leftJoin('books as b', 'oi.book_id', '=', 'b.book_id')
            ->where('oi.order_id', $order->order_id)
            ->select('oi.*', 'b.title', 'b.link_images')
            ->get();

        return view('client.orders.show', compact('order', 'items'));
    }

    public function cancel($id)
    {
        $order = Order::where('order_id', (int) $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return back()->with('error', 'Không tìm thấy đơn hàng!');
        }

        if (strtolower((string) $order->status) !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn hàng đang ở trạng thái Chờ xác nhận!');
        }

        $this->orderService->cancelOrder($order);

        return redirect()->route('orders.show', $order->order_id)
            ->with('success', 'Đã hủy đơn hàng và hoàn lại số lượng tồn kho thành công!');
    }

    public function editAddress($id)
    {
        return redirect()->route('orders.show', $id);
    }

    public function updateAddress(Request $request, $id)
    {
        $request->validate(['shipping_address' => 'required|string|max:500']);

        Order::where('order_id', (int) $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->update(['shipping_address' => $request->input('shipping_address')]);

        return redirect()->route('orders.show', $id)
            ->with('success', 'Đã cập nhật địa chỉ giao hàng!');
    }
}
