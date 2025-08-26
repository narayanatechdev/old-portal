<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $table = 'membership';

    // Allow mass assignment of these fields
    protected $fillable = [
            'lastname',
            'firstname',
            'title',
            'gender',
            'email',
            'date_of_birth',
            'category_of_membership',
            'subject_area',
            'other_subject_area',
            'current_position',
            'affiliation',
            'highest_qualification',
            'orcid',
            'researcher_id',
            'scopus_id',
            'google_scholar_url',
            'h_index',
            'number_of_publications',
            'research_interest',
            'achievements',
            'five_key_publications',
            'motivation_letter',
            'web_page',
            'city',
            'country',
            'membership_fee',
            'ir_number',
            'your_name_as_nominator',
            'your_email',
            'your_affiliation',
            'created_time',
            'membership_status_id'
        ];
    public $timestamps = false;

    
    public function membershipstatus()
    {
        return $this->belongsTo(MembershipStatus::class, 'membership_status_id', 'id');
    }
    
}
