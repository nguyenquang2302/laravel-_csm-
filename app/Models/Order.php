<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_code',
        'user_id',
        'recharge_key_id',
        'amount',
        'status',
        'payment_reference',
        'pending_since',
        'paid_at',
        'bank_transaction_id',
    ];

    protected $casts = [
        'amount' => 'decimal:0',
        'pending_since' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    public function rechargeKey(): BelongsTo
    {
        return $this->belongsTo(
            RechargeKey::class,
            'recharge_key_id',
            'CardId'
        );
    }
}
