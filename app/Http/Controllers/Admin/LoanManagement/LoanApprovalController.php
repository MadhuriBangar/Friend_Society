<?php

namespace App\Http\Controllers\Admin\LoanManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanApplication;
use App\Models\loan_application_statuses;
use Carbon\Carbon;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\LoanApprovalMail;

class LoanApprovalController extends Controller
{
     public function index()
    {
       // Controller
$applications = LoanApplication::with(['user', 'loanSetting', 'purpose'])
    ->where('status', 'pending')
    ->get();
        return view('admin.loan.approval.index', compact('applications'));
    }

      public function review($id)
{
    $application = LoanApplication::with(['user', 'loanSetting', 'purpose'])->findOrFail($id);

$loanAmount = $application->loan_amount;
$loanDuration = $application->loan_duration_months ?? $application->loanSetting->repayment_duration_months;
$gracePeriodDays = $application->loanSetting->grace_period_days ?? 0;

// Repayment start date = loan start date
$startDate = $application->repayment_start_date 
             ? Carbon::parse($application->repayment_start_date) 
             : now();

// Monthly repayment amount
$repaymentAmount = $application->repayment_amount_per_month ?? round($loanAmount / $loanDuration, 2);


// Generate schedule
$schedule = [];
for ($i = 1; $i <= $loanDuration; $i++) {
    // First installment is one month after start date
    $dueDate = $startDate->copy()->addMonths($i);

    // Add grace period only to last installment
    if ($i === $loanDuration) {
        $dueDate->addDays($gracePeriodDays);
    }
    $schedule[] = [
        'month' => $i,
        'due_date' => $dueDate->format('d M Y'),
        'amount' => $repaymentAmount,
    ];
}
// Repayment end date = last installment date
$repaymentEndDate = $schedule[$loanDuration - 1]['due_date'];

    return response()->json([
        'application' => $application,
        'schedule' => $schedule,
        'user' => $application->user,
        'loanSetting' => $application->loanSetting,
        'purpose' => $application->purpose,
        'repayment_start_date' => $startDate->format('Y-m-d'),
        // 'repayment_end_date' => $repaymentEndDate->format('Y-m-d'),
        
        'repayment_end_date' => $repaymentEndDate, 
        'repayment_amount_per_month' => $repaymentAmount,
        'approval_date' => now()->format('d M Y '), 
    ]);
}

public function approveFinal($id, Request $request)
{
    $application = LoanApplication::with('loanSetting', 'purpose', 'user')->findOrFail($id);
    $user = $application->user;

    // Check maximum active loans
    $activeLoans = LoanApplication::where('user_id', $user->id)
        ->where('status', 'Approved')
        ->count();

    $maxActive = $application->loanSetting->max_active_loans ?? 3;
    if ($activeLoans >= $maxActive) {
        return redirect()->back()->with('error', 'User has reached the maximum number of active loans.');
    }

    //  Check reapplication gap
    $lastLoan = LoanApplication::where('user_id', $user->id)
        ->where('status', 'Approved')
        ->latest('repayment_end_date')
        ->first();

    if ($lastLoan && $application->loanSetting->reapplication_gap_days) {
        $gapDays = $application->loanSetting->reapplication_gap_days;
        $unit = $application->loanSetting->reapplication_gap_unit ?? 'days';

        $nextAllowedDate = match ($unit) {
            'weeks' => Carbon::parse($lastLoan->approval_date)->addWeeks($gapDays),
            'months' => Carbon::parse($lastLoan->approval_date)->addMonths($gapDays),
            default => Carbon::parse($lastLoan->approval_date)->addDays($gapDays),
        };

        if (Carbon::now()->lt($nextAllowedDate)) {
            return redirect()->back()->with('error', 'User cannot reapply yet. Next eligible date: ' . $nextAllowedDate->format('d M Y'));
        }
    }

    //  Approve loan
    $loanAmount = $application->loan_amount;
    $loanDuration = $application->loan_duration_months ?? $application->loanSetting->repayment_duration_months;
    $gracePeriodDays = $application->loanSetting->grace_period_days ?? 0;

    $startDate = $application->repayment_start_date ?? now()->addDay();
    $repaymentAmount = $application->repayment_amount_per_month ?? round($loanAmount / $loanDuration, 2);
    $repaymentEndDate = Carbon::parse($startDate)->copy()->addMonths($loanDuration)->addDays($gracePeriodDays);

    $application->update([
        'status' => 'Approved',
        'approved_by' => auth()->id(),
        'approval_date' => now(),
        'repayment_start_date' => $startDate,
        'repayment_end_date' => $repaymentEndDate,
        'repayment_amount_per_month' => $repaymentAmount,
    ]);

    //  Log status
    loan_application_statuses::create([
        'loan_application_id' => $application->id,
        'status' => 'Approved',
        'action_by' => auth()->id(),
        'action_date' => now(),
        'remarks' => $request->notes,
    ]);

    //  Generate repayment schedule
    $schedule = [];
    for ($i = 1; $i <= $loanDuration; $i++) {
        $dueDate = Carbon::parse($startDate)->copy()->addMonths($i);
        if ($i === $loanDuration) $dueDate->addDays($gracePeriodDays);
        $schedule[] = [
            'month' => $i,
            'due_date' => $dueDate->format('d M Y'),
            'amount' => $repaymentAmount,
        ];
    }

    //  Generate PDF for loan agreement
    $pdfLoanAgreement = storage_path("app/public/loan_approval_{$application->id}.pdf");
    $html = view('admin.loan.approval.pdf', [
        'loan' => $application,
        'schedule' => $schedule,
        'approvalNote' => $request->notes
    ])->render();
    Browsershot::html($html)->save($pdfLoanAgreement);

    //  Prepare Truth in Lending Disclosure PDF path
    $truthDisclosure = storage_path("app/public/truth_in_lending_disclosure.pdf");

    //  Send email via Mailable with 2 attachments
    Mail::to($user->email)->send(new LoanApprovalMail(
        $user,
        $application,
        $request->notes,
        [$pdfLoanAgreement, $truthDisclosure]
    ));

    return redirect()->back()->with('success', 'Loan approved and email sent successfully.');
}

   


   public function reject($id, Request $request)
    {
        $application = LoanApplication::findOrFail($id);

        $application->update([
            'status' => 'Rejected',
            'notes' => $request->remarks,
        ]);

        // ✅ Log status history
        loan_application_statuses::create([
            'loan_application_id' => $application->id,
            'status' => 'Rejected',
            'action_by' => auth()->id(),
            'action_date' => now(),
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('error', 'Loan rejected.');
    }

    public function checkLimit($id)
{
    $application = LoanApplication::with('loanSetting')->findOrFail($id);

    $approvalsThisMonth = LoanApplication::where('loan_setting_id', $application->loan_setting_id)
        ->where('status', 'Approved')
        ->whereMonth('approval_date', Carbon::now()->month)
        ->whereYear('approval_date', Carbon::now()->year)
        ->count();

    $monthlyMax = $application->loanSetting->max_active_loans;

    if ($approvalsThisMonth >= $monthlyMax) {
        return response()->json([
            'success' => false,
            'message' => "Monthly limit reached! Only {$monthlyMax} approvals allowed for {$application->loanSetting->loan_name}."
        ]);
    }

    return response()->json(['success' => true]);
}

}
