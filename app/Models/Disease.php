<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    protected $fillable = [
        'category_id',
        'disease_name',
        'secondary_symptom',
        'tertiary_symptom',
        'duration',
        'progression',
        'intensity',
        'alcohol_use',
        'smoking',
        'hypertens',
        'diabetes',
        'diet_type',
        'probability',
        'reason',
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
