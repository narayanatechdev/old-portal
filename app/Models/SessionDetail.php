<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionDetail extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'organizer_id',
        'conference',
        'mode',
        'session_title',
        'introduction',
        'scope',
        'topics',
        'speakers',
        'committee_members',
        'sponsors',
        'expected_attendees',
        'additional_comments',
        'proposed_date',
        'proposed_place',
    ];

    protected $casts = [
        'proposed_date' => 'date',
        'expected_attendees' => 'integer',
    ];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }
}