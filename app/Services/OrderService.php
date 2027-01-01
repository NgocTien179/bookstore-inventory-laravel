<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public const DEFAULT_SHIPPING_FEE = 30000;

    /**
     * Validate and resolve an active coupon code.
     */
    public function resolveCoupon(?string $code): ?Coupon
    {
        if (empty($code)) {
            return null;
        }

        return Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])
            ->whereRaw('LOWER(status) = ?', ['active'])
            ->first();
    }

    /**
     * Place an order inside a database transaction with pessimistic stock locking.
     *
     * @throws RuntimeException When any item lacks sufficient stock.
     */
    public function placeOrder(
        User $user,
        int $cartId,
        Collection $cartItems,
        array $shippingData,
        string $paymentMethod,
        bool $isBankingPaid,
        ?string $couponCode = null
    ): Order {
        $initialStatus = ($paymentMethod === 'Banking' && $isBankingPaid) ? 'processing' : 'pending';
        $coupon = $this->resolveCoupon($couponCode);

        return DB::transaction(function () use (
            $user,
            $cartId,
            $cartItems,
            $shippingData,
            $paymentMethod,
            $initialStatus,
            $coupon
        ) {
            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($cartItems as $item) {
                $inventory = DB::table('inventory')
                    ->where('book_id', $item->book_id)
                    ->lockForUpdate()
                    ->first();

                if ($inventory && $inventory->stock < $item->quantity) {
                    throw new RuntimeException(
                        "Sách \"{$item->title}\" chỉ còn {$inventory->stock} cuốn trong kho."
                    );
                }

                $unitPrice = (float) $item->price * (100 - (float) ($item->discount ?? 0)) / 100;
                $subtotal += $unitPrice * (int) $item->quantity;

                $preparedItems[] = [
                    'book_id' => (int) $item->book_id,
                    'quantity' => (int) $item->quantity,
                    'price' => $unitPrice,
                    'inventory' => $inventory,
                ];
            }

            $discountAmount = $coupon ? $coupon->calculateDiscount($subtotal) : 0.0;
            $shippingFee = self::DEFAULT_SHIPPING_FEE;
            $totalAmount = max(0, $subtotal - $discountAmount) + $shippingFee;

            $order = Order::create([
                'user_id' => $user->user_id,
                'fullname' => $shippingData['fullname'] ?: $user->username,
                'phone' => $shippingData['phone'] ?: '',
                'total_amount' => $totalAmount,
                'status' => $initialStatus,
                'shipping_address' => $shippingData['shipping_address'],
                'payment_method' => $paymentMethod,
                'shipping_fee' => $shippingFee,
                'discount_amount' => $discountAmount,
                'coupon_code' => $coupon?->code,
                'notes' => $shippingData['notes'] ?? '',
            ]);

            foreach ($preparedItems as $line) {
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'book_id' => $line['book_id'],
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                ]);

                // Atomic stock deduction
                if ($line['inventory']) {
                    $newStock = max(0, (int) $line['inventory']->stock - $line['quantity']);
                    DB::table('inventory')
                        ->where('inventory_id', $line['inventory']->inventory_id)
                        ->update([
                            'stock' => $newStock,
                            'stock_status' => $newStock > 0 ? 'In Stock' : 'Out of Stock',
                            'last_updated' => now(),
                        ]);
                }

                // Atomic sold_quantity increment
                DB::table('books')
                    ->where('book_id', $line['book_id'])
                    ->increment('sold_quantity', $line['quantity']);
            }

            DB::table('cart_items')->where('cart_id', $cartId)->delete();

            return $order;
        });
    }

    /**
     * Cancel an order and atomically restore inventory stock & sold quantity.
     */
    public function cancelOrder(Order $order): void
    {
        if (strtolower((string) $order->status) === 'cancelled') {
            return;
        }

        DB::transaction(function () use ($order) {
            $items = OrderItem::where('order_id', $order->order_id)->get();

            foreach ($items as $item) {
                $inventory = DB::table('inventory')
                    ->where('book_id', $item->book_id)
                    ->lockForUpdate()
                    ->first();

                if ($inventory) {
                    $restoredStock = (int) $inventory->stock + (int) $item->quantity;
                    DB::table('inventory')
                        ->where('inventory_id', $inventory->inventory_id)
                        ->update([
                            'stock' => $restoredStock,
                            'stock_status' => $restoredStock > 0 ? 'In Stock' : 'Out of Stock',
                            'last_updated' => now(),
                        ]);
                }

                DB::table('books')
                    ->where('book_id', $item->book_id)
                    ->where('sold_quantity', '>=', $item->quantity)
                    ->decrement('sold_quantity', $item->quantity);
            }

            $order->status = 'cancelled';
            $order->save();
        });
    }
}
