<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'date',
        'status',
        'intent_id',
        'amount',
        'name',
        'invoice_id',
        'email',
    ];
}