<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organizer extends Model
{
    public $timestamps = false;

    protected $fillable = [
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

    public function coOrganizers(): HasMany
    {
        return $this->hasMany(CoOrganizer::class);
    }

    public function sessionDetails(): HasOne
    {
        return $this->hasOne(SessionDetail::class);
    }
}