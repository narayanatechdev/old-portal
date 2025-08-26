<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'name',
        'url',
        'emailbannerurl',
        'invitationbanner',
        'startNumber',
        'nextNumber',
        'status',
        'eventdate',
        'sequence',
        'payment_reminder'
    ];

    // const CREATED_AT = 'createdOn';
    // const UPDATED_AT = 'updateOn';

    public function topicCongresses()
    {
        return $this->hasMany(TopicCongress::class);
    }

    public function parent()
    {
        return $this->belongsTo(Event::class, 'parent_id');
    }
}
