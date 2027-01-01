<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'coupons';
    protected $primaryKey = 'coupon_id';
    public $timestamps = false;

    protected $fillable = [
        'code',
        'discount',
        'status',
        'created_at',
    ];

    /**
     * Calculate discount amount for a given subtotal.
     * Values <= 100 are treated as percentage; values > 100 as fixed VND discount.
     */
    public function calculateDiscount(float $subtotal): float
    {
        $value = (float) $this->discount;
        if ($value <= 0) {
            return 0.0;
        }

        if ($value <= 100) {
            return round($subtotal * ($value / 100), 0);
        }

        return min($subtotal, $value);
    }
}
