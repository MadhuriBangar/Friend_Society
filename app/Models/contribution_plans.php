<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class contribution_plans extends Model
{
      use HasFactory,SoftDeletes;
      protected $fillable = [
        'plan_name',
        'monthly_amount',
        'duration_months',
        'duration_unit', 
        'due_day',
        'grace_period',
        'penalty_per_day',
        'status',
    ];

}
