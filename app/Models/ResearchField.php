<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchField extends Model
{
    protected $fillable = ['name', 'subject_area_id'];

    // Relationship with SubjectArea
    public function subjectArea()
    {
        return $this->belongsTo(SubjectArea::class);
    }
}