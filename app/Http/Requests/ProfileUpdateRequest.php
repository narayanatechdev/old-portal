<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            // Personal Information
            'title' => ['nullable', 'string', 'max:10'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'in:male,female,other,prefer_not_to_say'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'alt_email' => ['nullable', 'string', 'email', 'max:255'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'dietary' => ['nullable', 'string', 'max:1000'],
            'accessibility' => ['nullable', 'string', 'max:1000'],
            
            // Emergency Contact
            'emergency_name' => ['nullable', 'string', 'max:255'],
            'emergency_relation' => ['nullable', 'string', 'max:255'],
            'emergency_email' => ['nullable', 'string', 'email', 'max:255'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
            
            // Postal Information
            'permanent_address' => ['nullable', 'string', 'max:1000'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'postal_country' => ['nullable', 'string', 'max:255'],
            
            // Academic Information
            'current_position' => ['nullable', 'string', 'max:255'],
            'academic_affiliation' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'academic_country' => ['nullable', 'string', 'max:255'],
            'highest_qualification' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'orcid' => ['nullable', 'string', 'max:50'],
            'researcher_id' => ['nullable', 'string', 'max:50'],
            'scopus_id' => ['nullable', 'string', 'max:50'],
            'google_scholar' => ['nullable', 'url', 'max:255'],
            'h_index' => ['nullable', 'string', 'max:10'],
            'publications' => ['nullable', 'integer', 'min:0'],
            'research_interest' => ['nullable', 'string', 'max:2000'],
            'achievements' => ['nullable', 'string', 'max:2000'],
            'key_publications' => ['nullable', 'string', 'max:2000'],
            
            // Avatar
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'alt_email' => 'alternative email',
            'emergency_name' => 'emergency contact name',
            'emergency_relation' => 'emergency contact relation',
            'emergency_email' => 'emergency contact email',
            'emergency_phone' => 'emergency contact phone number',
            'academic_affiliation' => 'academic affiliation',
            'academic_country' => 'academic country',
            'google_scholar' => 'Google Scholar URL',
            'h_index' => 'h-index',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'website.url' => 'Please enter a valid website URL',
            'google_scholar.url' => 'Please enter a valid Google Scholar URL',
            'publications.integer' => 'Number of publications must be a number',
            'publications.min' => 'Number of publications cannot be negative',
            'avatar.image' => 'The file must be an image',
            'avatar.mimes' => 'The image must be a JPEG, PNG, JPG or GIF file',
            'avatar.max' => 'The image size should not exceed 2MB',
        ];
    }
}