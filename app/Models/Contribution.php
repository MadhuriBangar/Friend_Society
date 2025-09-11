<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contribution extends Model
{
    use SoftDeletes;
     protected $fillable = [
         'plan_id', 
        'user_id',
        'amount',
        'month',
        'year',
        'due_date',
        'paid_date',
        'penalty_amount',
        'status',
    ];
    protected $casts = [
    'due_date' => 'date',
    'paid_date' => 'date',
];


      public function user()
    {
        return $this->belongsTo(User::class);
    }

      public function plan()
    {
        return $this->belongsTo(contribution_plans::class, 'plan_id');
    }
}
