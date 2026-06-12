<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Diagnosis extends Model
{
    protected $fillable = [
        'symptom_id',
        'diagnosis',
        'associated_symptoms',
        'progression',
        'severity',
        'age',
        'gender',
        'risk_factors',
    ];
 
    protected $casts = [
        'associated_symptoms' => 'array',
    ];
 
    public function symptom()
    {
        return $this->belongsTo(SubCategory::class, 'symptom_id');
    }
}
