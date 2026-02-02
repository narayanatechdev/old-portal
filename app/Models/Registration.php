<?php
// app/Models/Registration.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
class Registration extends Model
{
    use HasFactory;

    public function event()
     {
         return $this->belongsTo(Event::class);
     }

     public function user()
     {
         return $this->belongsTo(User::class);
     }
    protected $fillable = [
        'event_id',
        'user_id',
        'registernumber',
        'abstract_submission_id',
        'reg_name',
        'reg_price',
        'fellow_price',
        'kit_price',
        'membership_price',
        'accommodations_type',
        'accommodation_price',
        'dinner_price',
        'tour_price',
        'discount_type',
        'mode_payment_price',
        'discount',
        'total_price',
        'sendinvoice',
        'sendinvoicedate',
        'duedate',
        'reminder_count',
        'reminder_date',
        'reminder_type',
        'participant_details',
        'organization_details',
        'accompanying_details',
        'prepost_details',
        'accompanying_price',
        'participant_tours',
        'sub_total',
        'currency_type',
        'mode_payment_price',
        'bank_receipt_path',
        'transfer_date',
        'status'
    ];

    
    public function scopeFilter(Builder $query, array $filters)
    {
        if (isset($filters['event_id']) && $filters['event_id']) {
            $query->where('event_id', $filters['event_id']);
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }
}
