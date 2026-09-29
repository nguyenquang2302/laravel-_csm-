<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RechargeKey extends Model
{
    protected $table = 'rechargekeytb';

    protected $primaryKey = 'CardId';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'CardId',
        'CardKey',
        'CardValue',
        'ExpiryDate',
        'CreateDate',
        'CreateTime',
        'Status',
        'SoldUserId',
        'PendingSince',
        'PaidAt',
        'SoldDate',
        'SoldTime',
    ];

    protected $casts = [
        'CardValue' => 'decimal:0',
        'ExpiryDate' => 'date',
        'CreateDate' => 'date',
        'PendingSince' => 'datetime',
        'PaidAt' => 'datetime',
    ];

    public function rechargeCard()
    {
        return $this->belongsTo(
            RechargeCard::class,
            'CardId',
            'CardId'
        );
    }

    public function soldUser()
    {
        return $this->belongsTo(
            User::class,
            'SoldUserId',
            'id'
        );
    }

    public function orders()
    {
        return $this->hasMany(
            Order::class,
            'recharge_key_id',
            'CardId'
        );
    }

}
