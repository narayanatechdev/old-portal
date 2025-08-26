<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nomination;
use Illuminate\Support\Carbon;

class AwardsnominationController extends Controller
{
    // Save email to unsubscribed table
    public function store(Request $request)
    {
    
       
    
        

      
        // Create record in unsubscribed table
        Nomination::create([
            'email' => $request->email,
            'lastname' => $request->lastname,
            'firstname' => $request->firstname,
            'title' => $request->title,
            'gender' => $request->gender,
             'date_of_birth' => $request->date_of_birth,
            'category_of_nomination' => $request->category_of_nomination,
            'subject_area' => $request->subject_area,
            'other_subject_area' => $request->other_subject_area,
            'current_position' => $request->current_position,
            'affiliation' => $request->affiliation,
             'orcid' => $request->orcid,
            'researcher_id' => $request->researcher_id,
            'scopus_id' => $request->scopus_id,
            'google_scholar_url' => $request->google_scholar_url,
            'h_Index' => $request->h_index,
            'number_of_publications' => $request->number_of_publications,
            'research_interest' => $request->research_interest,
            'achievements' => $request->achievements,
            'five_key_publications' => $request->five_key_publications,
            'motivation_letter' => $request->motivation_letter,
            'web_page' => $request->web_page,
            'city' => $request->city,
            'country' => $request->country,
             'your_name_as_nominator' => $request->your_name_as_nominator,
            'your_email' => $request->your_email,
            'your_affiliation' => $request->your_affiliation,
            'created_time' => Carbon::now()
        ]);

        return response()->json(
            ['message' => 'Membership added successfully'], 201);
    }
}
