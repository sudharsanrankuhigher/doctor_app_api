<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class AssociatedSymptom extends Model
{
    protected $fillable = [
        'symptom_id',
        'associated_symptom',
    ];
 
    public function symptom()
    {
        return $this->belongsTo(SubCategory::class, 'symptom_id');
    }
}
