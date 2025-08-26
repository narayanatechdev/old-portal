<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipStatus extends Model
{
    // Define the table associated with the model
    protected $table = 'membership_statuses';

    // Define the primary key, if different from 'id'
    protected $primaryKey = 'id';

    // If the primary key is not an incrementing integer, set this
    // public $incrementing = false;

    // Define the attributes that are mass assignable
    protected $fillable = [
        'name', 'status','sequence'
    ];
}
