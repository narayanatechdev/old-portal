<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AbstractSubmission extends Model
{

     // Define the relationship with the Event model
     public function event()
     {
         return $this->belongsTo(Event::class);
     }
 
     // Define the relationship with the User model
     public function user()
     {
         return $this->belongsTo(User::class);
     }
 
     // Define the relationship with the TopicCongress model
     public function topicCongress()
     {
         return $this->belongsTo(TopicCongress::class);
     }

     public function theme()
     {
         return $this->belongsTo(Theme::class);
     }

     public function mode()
     {
         return $this->belongsTo(Mode::class);
     }

     // Define the relationship with the Status model
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

     public function researchDirections()
    {
        return $this->belongsToMany(ResearchDirection::class);
    }

    public function SubjectArea()
     {
         return $this->belongsTo(SubjectArea::class);
     }

      public function ResearchField()
     {
         return $this->belongsTo(ResearchField::class);
     }

    public function registrations()
    {
        return $this->hasOne(Registration::class, 'abstract_submission_id');
    }

    
    protected $fillable = [
        'registernumber',
        'user_id',
        'event_id',
        'topic_congress_id',
        'theme_id',
        'mode_id',
        'abstract_title',
        'webpage',
        'abstract_file',
        'biography_file',
        'status_id',
        'pregisternumber',
        'subject_area_id',
        'research_field_id',
        'abstract',
        'keywords',
        'authors',
        'copyright',
        'author_attend',
        'data_protection',
        'acknowledgement'
    ];

    public function scopeFilter(Builder $query, array $filters)
    {
        if (isset($filters['event_id']) && $filters['event_id']) {
            $query->where('event_id', $filters['event_id']);
        }
        if (isset($filters['title']) && $filters['title']) {
            $query->where('abstract_title', 'like', '%' . $filters['title'] . '%');
        }
        if (isset($filters['topic_id']) && $filters['topic_id']) {
            $query->where('topic_congress_id', $filters['topic_id']);
        }
        if (isset($filters['session_id']) && $filters['session_id']) {
            $query->where('theme_id', $filters['session_id']);
        }
        if (isset($filters['present_id']) && $filters['present_id']) {
            $query->where('mode_id', $filters['present_id']);
        }
        if (isset($filters['status_id']) && $filters['status_id']) {
            $query->where('status_id', $filters['status_id']);
        }

        return $query;
    }

    // Define relationships if needed
}
