<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoOrganizer extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'organizer_id',
        'title',
        'first_name',
        'last_name',
        'affiliation',
        'address',
        'country',
        'phone',
        'email',
        'alt_email',
    ];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }
}