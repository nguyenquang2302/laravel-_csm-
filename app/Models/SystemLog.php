<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    protected $connection = 'csm';

    protected $table = 'systemlogtb_copy';

    protected $primaryKey = 'SystemLogId';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'SystemLogId',
        'UserId',
        'MachineName',
        'IPAddress',
        'EnterDate',
        'EnterTime',
        'EndDate',
        'EndTime',
        'Status',
        'Note',
        'TimeUsed',
        'MoneyUsed',
        'PriceAppRentID',
        'AppRentMoneyUsed',
    ];

    protected $casts = [
        'SystemLogId' => 'integer',
        'UserId' => 'integer',
        'EnterDate' => 'date',
        'EndDate' => 'date',
        'Status' => 'integer',
        'TimeUsed' => 'integer',
        'MoneyUsed' => 'integer',
        'PriceAppRentID' => 'integer',
        'AppRentMoneyUsed' => 'integer',
    ];
}
