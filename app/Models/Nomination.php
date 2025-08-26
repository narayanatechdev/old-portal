<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nomination extends Model
{
    protected $table = 'nomination';

    // Allow mass assignment of these fields
    protected $fillable = [
            'lastname',
            'firstname',
            'title',
            'gender',
            'email',
            'date_of_birth',
            'category_of_nomination',
            'subject_area',
            'other_subject_area',
            'current_position',
            'affiliation',
           
            'orcid',
            'researcher_id',
            'scopus_id',
            'google_scholar_url',
            'h_Index',
            'number_of_publications',
            'research_interest',
            'achievements',
            'five_key_publications',
            'motivation_letter',
            'web_page',
            'city',
            'country',
            'your_name_as_nominator',
            'your_email',
            'your_affiliation',
            'created_time'];
    public $timestamps = false;

    // Define column names that are non-standard
    protected $casts = [
        '1st_reminder' => 'string',   // Make sure to handle the database column type correctly
        '2nd_reminder' => 'string',
    ];

    // If needed, create an accessor for custom property names
    public function getFirstReminderAttribute()
    {
        return $this->attributes['1st_reminder'];
    }

    public function getSecondReminderAttribute()
    {
        return $this->attributes['2nd_reminder'];
    }
}
