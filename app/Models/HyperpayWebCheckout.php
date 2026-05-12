<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HyperpayWebCheckout extends Model
{
    protected $table = 'hyperpay_web_checkouts';

    protected $fillable = [
        'checkout_id',
        'merchant_transaction_id',
        'entity_id',
        'channel',
        'amount_sar_integer',
        'currency',
        'result_code',
        'mapped_outcome',
        'create_response',
        'status_response',
    ];

    protected $casts = [
        'amount_sar_integer' => 'integer',
        'create_response' => 'array',
        'status_response' => 'array',
    ];
}
