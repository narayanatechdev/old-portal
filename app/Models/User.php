<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // Basic User Info
        'registration_type', 'submit_abstract', 'title', 'first_name', 'middle_name', 'last_name',
        'gender', 'email', 'password', 'email_verification_token', 'is_admin',
        
        // Contact Info
        'country_code', 'work_phone', 'phone', 'alt_email', 'alternative_email', 'email_domain',
        
        // Personal Info
        'date_of_birth', 'affiliation', 'country', 'country_id',
        
        // Emergency Contact
        'emergency_name', 'emergency_relation', 'emergency_email', 'emergency_phone',
        
        // Postal Info
        'permanent_address', 'postal_code', 'postal_country',
    
        // Academic Info
        'current_position', 'academic_affiliation', 'city', 'academic_country',
        'highest_qualification', 'website', 'orcid', 'researcher_id', 'scopus_id',
        'google_scholar', 'h_index', 'publications', 'research_interest',
        'achievements', 'key_publications',
    
        // Additional
        'dietary', 'accessibility', 'avatar','token_expires_at',
    ];    
    

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFormattedPhoneAttribute()
    {
        // Assuming the phone number is stored in a format like "1234567890"
        $phone = $this->phone;

        // Example formatting: (123) 456-7890
        if ($phone) {
            return preg_replace('/^(\d{3})(\d{3})(\d{4})$/', '($1) $2-$3', $phone);
        }

        return 'N/A'; // Or return an empty string
    }

    
}