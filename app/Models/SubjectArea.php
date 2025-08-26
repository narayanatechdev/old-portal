<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectArea extends Model
{
    protected $fillable = ['name'];

    // Relationship with ResearchField
    public function researchFields()
    {
        return $this->hasMany(ResearchField::class);
    }
}