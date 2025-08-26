<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unsubscribed extends Model
{
    protected $table = 'unsubscribed';

    // Allow mass assignment of these fields
    protected $fillable = ['email', 'created_time'];

    // Disable timestamps since we are manually handling created_time
    public $timestamps = false;
}
