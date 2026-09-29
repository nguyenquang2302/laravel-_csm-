<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RechargeCard extends Model
{
    protected $table = 'rechargecardtb';

    protected $primaryKey = 'CardId';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'CardId',
        'CardCode',
        'CardValue',
        'ExpiryDate',
        'CreateDate',
        'CreateTime',
        'ModifyDate',
        'ModifyTime',
        'Status',
        'UserId',
        'Note',
    ];

    protected $casts = [
        'CardValue' => 'decimal:0',
        'ExpiryDate' => 'date',
        'CreateDate' => 'date',
    ];
}
