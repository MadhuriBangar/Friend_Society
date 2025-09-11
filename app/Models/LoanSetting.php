<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanSetting extends Model
{
    
    use HasFactory;
protected $fillable = [
     'loan_name',
     'min_loan_amount',
    'max_loan_amount',
    'max_active_loans',
    'reapplication_gap_days',
    'reapplication_gap_unit',       
    'repayment_duration_months',
    'repayment_duration_unit',
    'grace_period_days',      
    'penalty_per_day',    
    'status'
];
}
