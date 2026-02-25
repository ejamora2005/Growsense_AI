<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitorPlantSet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plant_label',
        'days_planted',
        'planted_on',
        'is_active',
    ];

    protected $casts = [
        'planted_on' => 'date',
        'is_active' => 'boolean',
    ];
}
