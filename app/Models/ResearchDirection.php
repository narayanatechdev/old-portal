<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchDirection extends Model
{
    use HasFactory;

    // Define the table name if it's not the plural form of the model name
    protected $table = 'research_directions';

    // Define the fillable fields (fields that can be mass assigned)
    protected $fillable = [
        'research_field_id',
        'name'
    ];

    // Define the relationship to the ResearchField model (one-to-many relationship)
    public function researchField()
    {
        return $this->belongsTo(ResearchField::class, 'research_field_id');
    }

     public function abstractSubmissions()
    {
        return $this->belongsToMany(AbstractSubmission::class);
    }
}