<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index(Request $request)
    {
        $query = Order::query();
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $orders = $query->orderByDesc('order_id')->paginate(12)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('order_id', (int) $id)->first();
        if (!$order) {
            abort(404);
        }

        $items = DB::table('order_items as oi')
            ->leftJoin('books as b', 'oi.book_id', '=', 'b.book_id')
            ->where('oi.order_id', $order->order_id)
            ->select('oi.*', 'b.title', 'b.link_images')
            ->get();

        return view('admin.orders.show', compact('order', 'items'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::where('order_id', (int) $id)->first();
        if (!$order) {
            abort(404);
        }

        $newStatus = strtolower(trim((string) $request->input('status')));
        if ($newStatus === '') {
            return back();
        }

        if ($newStatus === 'cancelled' && strtolower((string) $order->status) !== 'cancelled') {
            $this->orderService->cancelOrder($order);
        } else {
            $order->status = $newStatus;
            $order->save();
        }

        return redirect()->route('admin.orders.show', (int) $id)
            ->with('success', 'Đã cập nhật trạng thái đơn hàng #' . $id . '!');
    }
}
