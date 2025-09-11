<?php

namespace App\Http\Controllers\Admin\LoanManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanSetting;

class LoanSettingController extends Controller
{
    public function index()
    {
        $settings = LoanSetting::all();
        return view('admin.loan.loan_settings.index', compact('settings'));
    }

    public function create()
    {
        return view('admin.loan.loan_settings.create');
    }
    /**
     * Convert gap to days
     */
    private function convertToDays($value, $unit)
    {
        return match ($unit) {
            'days' => $value,
            'months' => $value * 30,
            'years' => $value * 365,
            default => $value,
        };
    }

    /**
     * Convert duration to months
     */
    private function convertToMonths($value, $unit)
    {
        return match ($unit) {
            'days' => ceil($value / 30),
            'months' => $value,
            'years' => $value * 12,
            default => $value,
        };
    }
    public function store(Request $request)
    {
        $request->validate([
            'loan_name' => 'required',
            'min_loan_amount' => 'required|numeric',
            'max_loan_amount' => 'required|numeric',
            'max_active_loans' => 'required|integer',
            'reapplication_gap_value' => 'required|integer',
            'reapplication_gap_unit' => 'required|in:days,months,years',
            'repayment_duration_value' => 'required|integer',
            'repayment_duration_unit' => 'required|in:days,months,years',
             'grace_period_days' => 'required|integer|min:1',
             'penalty_per_day' => 'required|numeric|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        // Convert gap and duration to storage format
        $reapplication_gap_days = $this->convertToDays($request->reapplication_gap_value, $request->reapplication_gap_unit);
        $repayment_duration_months = $this->convertToMonths($request->repayment_duration_value, $request->repayment_duration_unit);

      LoanSetting::create([
    'loan_name' => $request->loan_name,
     'min_loan_amount' => $request->min_loan_amount,
    'max_loan_amount' => $request->max_loan_amount,
    'max_active_loans' => $request->max_active_loans,
    'reapplication_gap_days' => $this->convertToDays($request->reapplication_gap_value, $request->reapplication_gap_unit),
    'reapplication_gap_unit' => $request->reapplication_gap_unit,       // save unit
    'repayment_duration_months' => $this->convertToMonths($request->repayment_duration_value, $request->repayment_duration_unit),
    'repayment_duration_unit' => $request->repayment_duration_unit, 
    'grace_period_days' => $request->grace_period_days,   
    'penalty_per_day' => $request->penalty_per_day,     
    'status' => $request->status,
]);

        return redirect()->route('loan-settings.index')->with('success', 'Loan Setting added successfully.');
    }

    public function edit($id)
    {
        $setting = LoanSetting::findOrFail($id);
        return view('admin.loan.loan_settings.edit', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'max_loan_amount' => 'required|numeric',
            'max_active_loans' => 'required|integer',
            'reapplication_gap_value' => 'required|integer',
            'reapplication_gap_unit' => 'required|in:days,months,years',
            'repayment_duration_value' => 'required|integer',
            'repayment_duration_unit' => 'required|in:days,months,years',
            'status' => 'required|in:active,inactive',
        ]);

        $setting = LoanSetting::findOrFail($id);

        // Convert gap and duration to storage format (example: in days/months)
        $reapplication_gap_days = $this->convertToDays($request->reapplication_gap_value, $request->reapplication_gap_unit);
        $repayment_duration_months = $this->convertToMonths($request->repayment_duration_value, $request->repayment_duration_unit);

      $setting->update([
            'loan_name' => $request->loan_name,
  'min_loan_amount' => $request->min_loan_amount,
    'max_loan_amount' => $request->max_loan_amount,
    'max_active_loans' => $request->max_active_loans,
    'reapplication_gap_days' => $this->convertToDays($request->reapplication_gap_value, $request->reapplication_gap_unit),
    'reapplication_gap_unit' => $request->reapplication_gap_unit,
    'repayment_duration_months' => $this->convertToMonths($request->repayment_duration_value, $request->repayment_duration_unit),
    'repayment_duration_unit' => $request->repayment_duration_unit,
     'grace_period_days' => $request->grace_period_days,
    'penalty_per_day' => $request->penalty_per_day,
    'status' => $request->status,
]);

        return redirect()->route('loan-settings.index')->with('success', 'Loan Setting updated successfully.');
    }

    public function destroy($id)
    {
        $setting = LoanSetting::findOrFail($id);
        $setting->delete();

        return redirect()->route('loan-settings.index')->with('success', 'Loan Setting deleted successfully.');
    }
}
