<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'registration_id',
        'user_id',

        'session_id',
        'payment_method',
        'intent_id',

        'status',
        'amount',
        'currency',
        'gateway',

        'invoice_id',
        'name',
        'email',

        'paid_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount'  => 'decimal:2',
    ];
}
