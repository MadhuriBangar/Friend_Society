<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LoanApplication;
use App\Models\User;

class loan_application_statuses extends Model
{
    protected $fillable = [
        'loan_application_id',
        'status',
        'action_by',
        'action_date',
        'remarks',
    ];

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class);
    }

    public function actionBy()
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
