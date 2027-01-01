<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'book_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'author',
        'price',
        'discount',
        'description',
        'link_images',
        'category_id',
        'sold_quantity',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class, 'book_id', 'book_id');
    }

    public function getDiscountedPriceAttribute(): float
    {
        $discount = (float) ($this->discount ?? 0);
        return (float) $this->price * (100 - $discount) / 100;
    }
}
