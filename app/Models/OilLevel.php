<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilLevel extends Model
{
     protected $fillable = [
        'user_id',
        'total_family_count',
        'adults_count',
        'child_count',
        'child_age',
        'estimated_monthly_oil',
        'real_time_monthly_oil',
        'perday_oil_usage',
        'oils',
        'guest_adults_count',
        'guest_children_count',
        'guest_staying_days',
        'guest_start_date'
     ];

     protected $casts = [
         'child_age' => 'array',
         'oils' => 'array'
     ];
}
