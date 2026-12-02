<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtsavPlan extends Model
{
    protected $table = 'utsav_plans';

    protected $fillable = ['festival_name', 'falls_on', 'tithi_name', 'temple_name', 'food_plan', 'public', 'plan'];

    protected $casts = ['falls_on' => 'date', 'public' => 'boolean'];
}
