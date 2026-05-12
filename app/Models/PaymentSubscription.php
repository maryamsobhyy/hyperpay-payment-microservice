<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentSubscription extends Model
{
    use HasFactory;

    protected $table = 'payment_subscriptions';

    protected $fillable = [
        'project_id',
        'payment_id',
        'user_reference',
        'plan_id',
        'status',
        'renewal_date',
        'provider_subscription_id',
    ];

    protected $casts = [
        'renewal_date' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}

