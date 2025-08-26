<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternalData extends Model
{
    protected $table = 'internal_data';
    protected $guarded = [];
    protected $primaryKey = 'Email';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

}
