<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductOrder extends Model
{
    protected $fillable = [
        'customer_id',
        'amount',
        'paid_amount',
        'payment_status',
        'payment_method',
        'payment_date',
        'status',
        'stock_applied_at',
    ];

    protected $casts = [
        'amount'           => 'decimal:0',
        'paid_amount'      => 'decimal:0',
        'payment_date'     => 'datetime',
        'stock_applied_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class);
    }
}
