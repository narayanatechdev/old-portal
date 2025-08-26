<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbstractSubmissionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Adjust authorization logic as needed
    }

    public function rules()
    {
        return [
            'registernumber' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'event_id' => 'required|exists:events,id',
            'topic_congress_id' => 'required',
            'theme_id' => 'required|exists:themes,id',
            'mode_id' => 'required|exists:modes,id',
            'abstract_title' => 'required|string',
            'webpage' => 'nullable|url',
            'abstract_file' => 'required|file|mimes:doc,docx|max:2048', // adjust file types and size limit as needed
            'biography_file' => 'required|file|mimes:doc,docx|max:2048', // adjust file types and size limit as needed
        ];
    }
}

