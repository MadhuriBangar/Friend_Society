<?php

namespace Modules\Members\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\LoanSetting;
use App\Models\LoanPurpose;
use App\Models\loan_application_statuses;

class LoanApplication extends Model
{
    use SoftDeletes;

    protected $table = 'loan_applications';

    protected $fillable = [
        'loan_setting_id',
        'loan_purpose_id',
        'user_id',
        'loan_amount',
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

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loanSetting()
    {
        return $this->belongsTo(LoanSetting::class);
    }

    public function loanPurpose()
    {
        return $this->belongsTo(LoanPurpose::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    // New: Status history
    public function statuses()
    {
        return $this->hasMany(loan_application_statuses::class, 'loan_application_id');
    }
}
