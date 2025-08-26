<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopicCongress extends Model
{
    use HasFactory;

    protected $table = 'topic_congress';

    protected $fillable = [
        'event_id',
        'title',
        'alias_name',
        'status',
        'sequence',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function themes()
    {
        return $this->hasMany(Theme::class);
    }
}
