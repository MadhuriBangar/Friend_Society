<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\loan_application_statuses;

class LoanApplication extends Model
{
 use HasFactory;
 
   use SoftDeletes;

    protected $table = 'loan_applications';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'loan_setting_id',
        'loan_amount',
         'loan_purpose_id',
        'other_purpose',
        'loan_duration_months',
        'repayment_start_date',
        'repayment_end_date',
        'repayment_amount_per_month',
        'status',
        'approved_by',
        'approval_date',
        'notes',
        'terms_accepted',
    ];
    
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function loanSetting()
{
    return $this->belongsTo(LoanSetting::class, 'loan_setting_id');
}

public function purpose()
{
    return $this->belongsTo(LoanPurpose::class, 'loan_purpose_id');
}

public function loan_application_statuses()
{
    return $this->hasMany(loan_application_statuses::class, 'loan_application_id', 'id');
}

public function latestRejectedStatus()
{
    return $this->loan_application_statuses()
                ->where('status', 'Rejected')
                ->orderBy('action_date', 'desc')
                ->first();
}
}


