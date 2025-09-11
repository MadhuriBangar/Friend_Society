<?php

namespace App\Http\Controllers\Admin\LoanManagement;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Models\User;
use App\Models\LoanSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LoanPurpose;
use App\Models\contribution_plans;
use App\Models\Contribution;
use Carbon\Carbon;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\Browsershot\Browsershot;


class LoanApplicationController extends Controller
{
    public function index()
    {
        $loanApplications = LoanApplication::with(['user', 'approvedBy'])->latest()->paginate(10);
        
        return view('admin.loan.loan_application.index', compact('loanApplications'));
    }

public function create()
{
    $roleId = 2; // role-->member
    $plan = contribution_plans::find(1);

    $users = User::whereHas('roles', function($q) use ($roleId) {
            $q->where('id', $roleId);
        })
        ->whereHas('contributions', function($q) use ($plan) {
            $q->where('plan_id', $plan->id)
              ->whereIn('status', ['paid', 'late']);
        }, '>=', $plan->duration_months)
        ->get()
        ->filter(function($user) use ($plan) {
            // Check for active loans
            $activeLoan = LoanApplication::where('user_id', $user->id)
                ->whereIn('status', ['Approved','Active'])
                ->first();

            if ($activeLoan) {
                return false; // exclude member with active loan
            }

            // Check last approved loan and reapplication gap
            $lastLoan = LoanApplication::where('user_id', $user->id)
                ->where('status', 'Approved')
                ->latest('repayment_end_date')
                ->first();

            if ($lastLoan) {
                $loanSetting = LoanSetting::find($lastLoan->loan_setting_id);
                $gapDays = $loanSetting->reapplication_gap_days ?? 0;
                $gapUnit = $loanSetting->reapplication_gap_unit ?? 'days';

                $eligibleDate = Carbon::parse($lastLoan->repayment_end_date)->add($gapDays, $gapUnit);
                if (now()->lt($eligibleDate)) {
                    return false; // still in reapplication gap
                }
            }

            return true; // eligible member
        });

    $loanSettings = LoanSetting::where('status', 'active')->get();
    $loanPurposes = LoanPurpose::where('is_active', 1)->get();

    return view('admin.loan.loan_application.create', compact('users', 'loanSettings','loanPurposes'));
}





// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'user_id' => 'required|exists:users,id',
//         'loan_setting_id' => 'required|exists:loan_settings,id',
//         'loan_amount' => 'required|numeric|min:0',

//         'loan_purpose_id' => [
//             'required',
//             function ($attribute, $value, $fail) {
//                 if ($value !== 'other' && !\App\Models\LoanPurpose::where('id', $value)->exists()) {
//                     $fail('The selected loan purpose is invalid.');
//                 }
//             }
//         ],
//         'other_purpose' => 'required_if:loan_purpose_id,other|nullable|string|max:255',
//         'loan_duration_months' => 'nullable|integer|min:1',
//         'repayment_start_date' => 'nullable|date',
//         'repayment_end_date' => 'nullable|date|after_or_equal:repayment_start_date',
//         'repayment_amount_per_month' => 'nullable|numeric|min:0',
//         'notes' => 'nullable|string',
//     ]);

//     // ✅ Eligibility check (Plan 1)
//     $plan = contribution_plans::find(1);
//     $paidInstallments = Contribution::where('user_id', $request->user_id)
//         ->where('plan_id', 1)
//         ->whereIn('status', ['paid', 'late'])
//         ->count();

//     if (!$plan || $paidInstallments < $plan->duration_months) {
//         return redirect()->back()
//             ->withInput()
//             ->withErrors(['user_id' => 'This member is not eligible for a loan yet. They must complete contribution first.']);
//     }

//     // ✅ Apply LoanSetting rules
//     $loanSetting = LoanSetting::find($request->loan_setting_id);

//     // Check loan amount
//     if ($request->loan_amount < $loanSetting->min_loan_amount || $request->loan_amount > $loanSetting->max_loan_amount) {
//         return redirect()->back()
//             ->withInput()
//             ->withErrors([
//                 'loan_amount' => "Loan amount must be between {$loanSetting->min_loan_amount} and {$loanSetting->max_loan_amount}."
//             ]);
//     }

//     // Check loan duration
//     if ($request->loan_duration_months > $loanSetting->repayment_duration_months) {
//         return redirect()->back()
//             ->withInput()
//             ->withErrors([
//                 'loan_duration_months' => "Loan duration cannot exceed {$loanSetting->repayment_duration_months} months."
//             ]);
//     }

//     // Optional: Check reapplication gap if user has previous approved loans
//     $lastLoan = LoanApplication::where('user_id', $request->user_id)
//         ->where('loan_setting_id', $request->loan_setting_id)
//         ->where('status', 'Approved')
//         ->latest()
//         ->first();

//     if ($lastLoan) {
//         $daysSinceLastLoan = now()->diffInDays($lastLoan->approval_date);
//         if ($daysSinceLastLoan < $loanSetting->reapplication_gap_days) {
//             return redirect()->back()
//                 ->withInput()
//                 ->withErrors([
//                     'user_id' => "Member can reapply only after {$loanSetting->reapplication_gap_days} days since last approved loan."
//                 ]);
//         }
//     }

//     // ✅ Handle loan purpose
//     if ($request->loan_purpose_id === 'other') {
//         $validated['loan_purpose_id'] = null;
//         $validated['other_purpose'] = $request->other_purpose;
//     } else {
//         $validated['loan_purpose_id'] = $request->loan_purpose_id;
//         $validated['other_purpose'] = null;
//     }

//     // ✅ Auto approve for now
//     $validated['status'] = 'Approved';
//     $validated['approved_by'] = Auth::id();
//     $validated['approval_date'] = now();

//     LoanApplication::create($validated);

//     return redirect()->route('loan-application.index')
//         ->with('success', 'Loan application created successfully.');
// }

public function store(Request $request) 
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'loan_setting_id' => 'required|exists:loan_settings,id',
        'loan_amount' => 'required|numeric|min:0',
        'loan_purpose_id' => 'required',
        'other_purpose' => 'nullable|string|max:255',
        'loan_duration_months' => 'nullable|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    $user = User::findOrFail($request->user_id);
    $loanSetting = LoanSetting::findOrFail($request->loan_setting_id);

    // ✅ Dynamic max loans per month check
    $currentMonth = now()->month;
    $currentYear = now()->year;

    $activeLoansThisMonth = LoanApplication::where('loan_setting_id', $loanSetting->id)
        ->where('status', 'Approved')
        ->whereMonth('approval_date', $currentMonth)
        ->whereYear('approval_date', $currentYear)
        ->count();

    $maxLoansPerMonth = $loanSetting->max_active_loans ?? 3; // fallback if null

    if ($activeLoansThisMonth >= $maxLoansPerMonth) {
        if ($request->ajax()) {
            return response()->json(['errors' => ['loan_setting_id' => ["Maximum {$maxLoansPerMonth} active loans for {$loanSetting->loan_name} have already been approved this month."]]], 422);
        }
        return back()->withInput()
            ->withErrors([
                'loan_setting_id' => "Maximum {$maxLoansPerMonth} active loans for {$loanSetting->loan_name} have already been approved this month."
            ]);
    }

    // Check contribution plan completion
    $plan = contribution_plans::find(1); // Plan 1
    $paidInstallments = Contribution::where('user_id', $user->id)
        ->where('plan_id', $plan->id)
        ->whereIn('status', ['paid', 'late'])
        ->count();

    if ($paidInstallments < $plan->duration_months) {
        if ($request->ajax()) {
            return response()->json(['errors' => ['user_id' => 'Member must complete the contribution plan before applying for a loan.']], 422);
        }
        return back()->withInput()
            ->withErrors(['user_id' => 'Member must complete the contribution plan before applying for a loan.']);
    }

    // Check active loans per user
    $activeLoan = LoanApplication::where('user_id', $user->id)
        ->whereIn('status', ['Approved','Active'])
        ->first();

    if ($activeLoan) {
        if ($request->ajax()) {
            return response()->json(['errors' => ['user_id' => 'Member already has an active loan.']], 422);
        }
        return back()->withInput()
            ->withErrors(['user_id' => 'Member already has an active loan.']);
    }

    // Check last loan & reapplication gap
    $lastLoan = LoanApplication::where('user_id', $user->id)
        ->where('status', 'Approved')
        ->latest('repayment_end_date')
        ->first();

    if ($lastLoan) {
        $gapDays = $loanSetting->reapplication_gap_days;
        $gapUnit = $loanSetting->reapplication_gap_unit ?? 'days';
        $eligibleDate = Carbon::parse($lastLoan->repayment_end_date)->add($gapDays, $gapUnit);

        if (now()->lt($eligibleDate)) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['user_id' => "Member can reapply only after {$eligibleDate->format('d-m-Y')}"]], 422);
            }
            return back()->withInput()
                ->withErrors(['user_id' => "Member can reapply only after {$eligibleDate->format('d-m-Y')}"]);
        }
    }

    // Validate loan amount
    if ($request->loan_amount < $loanSetting->min_loan_amount || $request->loan_amount > $loanSetting->max_loan_amount) {
        if ($request->ajax()) {
            return response()->json(['errors' => ['loan_amount' => "Loan amount must be between {$loanSetting->min_loan_amount} and {$loanSetting->max_loan_amount}."]], 422);
        }
        return back()->withInput()
            ->withErrors(['loan_amount' => "Loan amount must be between {$loanSetting->min_loan_amount} and {$loanSetting->max_loan_amount}."]);
    }

    // Determine loan duration
    $loanDurationMonths = (int) ($request->loan_duration_months ?? $loanSetting->repayment_duration_months);
    if ($loanDurationMonths > $loanSetting->repayment_duration_months) {
        if ($request->ajax()) {
            return response()->json(['errors' => ['loan_duration_months' => "Loan duration cannot exceed {$loanSetting->repayment_duration_months} months."]], 422);
        }
        return back()->withInput()
            ->withErrors(['loan_duration_months' => "Loan duration cannot exceed {$loanSetting->repayment_duration_months} months."]);
    }

    // ✅ Correct repayment end date calculation
    $repayment_start_date = now()->addDay();
    $repayment_end_date = $repayment_start_date->copy()
        ->addMonths($loanDurationMonths)
        ->addDays($loanSetting->grace_period_days);

    $repayment_amount_per_month = $request->loan_amount / $loanDurationMonths;

    // Handle loan purpose (fix: use $request, not $validated which isn't defined yet)
    $loan_purpose_id = ($request->loan_purpose_id === 'other') ? null : $request->loan_purpose_id;
    $other_purpose = ($request->loan_purpose_id === 'other') ? $request->other_purpose : null;

    // Base validated data
    $baseData = [
        'user_id' => $request->user_id,
        'loan_setting_id' => $request->loan_setting_id,
        'loan_amount' => $request->loan_amount,
        'loan_purpose_id' => $loan_purpose_id,
        'other_purpose' => $other_purpose,
        'loan_duration_months' => $loanDurationMonths,
        'repayment_start_date' => $repayment_start_date,
        'repayment_end_date' => $repayment_end_date,
        'repayment_amount_per_month' => $repayment_amount_per_month,
        'penalty_per_day' => $loanSetting->penalty_per_day,
        'notes' => $request->notes,
    ];

    $action = $request->action ?? 'save';

    if ($action === 'preview') {
        // Temporary save with 'Pending' status for preview
        $baseData['status'] = 'Pending';
        $baseData['approved_by'] = null;
        $baseData['approval_date'] = null;

        $loanApplication = LoanApplication::create($baseData);

        // Generate repayment schedule for preview
        $repaymentSchedule = [];
        $currentDate = $repayment_start_date->copy()->addMonth(); // First payment after start
        for ($i = 1; $i <= $loanDurationMonths; $i++) {
            $installmentDate = $currentDate->copy();
            if ($i === $loanDurationMonths) {
                $installmentDate->addDays($loanSetting->grace_period_days);
            }
            $repaymentSchedule[] = [
                'installment' => $i,
                'date' => $installmentDate->format('d-m-Y'),
                'amount' => round($repayment_amount_per_month, 2),
            ];
            $currentDate->addMonth();
        }

        $html = view('admin.loan.loan_application.invoice_modal', compact('loanApplication', 'repaymentSchedule'))->render();

        return response()->json([
            'html' => $html,
            'loan_id' => $loanApplication->id 
        ]);

    } elseif ($action === 'save') {
        // Find the pending loan from preview and approve it
        $pendingLoan = LoanApplication::where('user_id', $request->user_id)
            ->where('status', 'Pending')
            ->where('loan_amount', $request->loan_amount)
            ->latest()
            ->first();

        if (!$pendingLoan) {
            return response()->json(['error' => 'Pending loan not found for approval.'], 400);
        }

        // Update to approved
        $pendingLoan->update([
            'status' => 'Approved',
            'approved_by' => Auth::id(),
            'approval_date' => now(),
        ]);

     

        return response()->json([
            'success' => true,
            'message' => 'Loan approved and created successfully.',
            'redirect' => route('loan-application.index')
        ]);

    }

    // Fallback for non-AJAX "Save Only"
    $baseData['status'] = 'Approved';
    $baseData['approved_by'] = Auth::id();
    $baseData['approval_date'] = now();

    LoanApplication::create($baseData);

    return redirect()->route('loan-application.index')
        ->with('success', 'Loan application created and approved successfully.');
}





   public function edit(LoanApplication $loanApplication)
{
    $roleId = 2; // role-->member
    $users = User::whereHas('roles', function($q) use ($roleId) {
        $q->where('id', $roleId);
    })->get();

    $loanSettings = LoanSetting::where('status', 'active')->get();
    $loanPurposes = LoanPurpose::where('is_active', 1)->get();

    return view('admin.loan.loan_application.edit', compact('loanApplication', 'users', 'loanSettings', 'loanPurposes'));
}


public function update(Request $request, LoanApplication $loanApplication)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'loan_setting_id' => 'required|exists:loan_settings,id',
        'loan_amount' => 'required|numeric|min:0',
        'loan_purpose_id' => 'required|exists:loan_purposes,id',
        'other_purpose' => 'nullable|string|max:255',
        'loan_duration_months' => 'nullable|integer|min:1',
        'repayment_start_date' => 'nullable|date',
        'repayment_end_date' => 'nullable|date|after_or_equal:repayment_start_date',
        'repayment_amount_per_month' => 'nullable|numeric|min:0',
        'status' => 'required|in:Pending,Approved,Rejected',
        'approved_by' => 'nullable|exists:users,id',
        'approval_date' => 'nullable|date',
        'notes' => 'nullable|string',
    ]);

    // Handle "Other Purpose"
    if ($request->loan_purpose_id == LoanPurpose::where('name', 'Other')->value('id')) {
        $validated['other_purpose'] = $request->other_purpose;
    } else {
        $validated['other_purpose'] = null;
    }

    $loanApplication->update($validated);

    return redirect()->route('loan-application.index')
        ->with('success', 'Loan application updated successfully.');
}



    public function destroy(LoanApplication $loanApplication)
    {
        $loanApplication->delete();
        return redirect()->route('loan-application.index')
            ->with('success', 'Loan application deleted successfully.');
    }


//    check eligibility criteria 
    public function checkEligibility(User $user)
{
    $plan = contribution_plans::find(1);
    $paidInstallments = Contribution::where('user_id', $user->id)
        ->where('plan_id', 1)
        ->whereIn('status', ['paid', 'late'])
        ->count();

    $eligible = $plan && $paidInstallments >= $plan->duration_months;

    return response()->json(['eligible' => $eligible]);
}

public function getMemberInfo($id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json(['email' => '', 'phone' => '']);
    }

    return response()->json([
        'email' => $user->email,
        'phone' => $user->phone,
    ]);
}


public function showInvoice(LoanApplication $loanApplication)
{
    $repaymentSchedule = [];

    $startDate = Carbon::parse($loanApplication->repayment_start_date);
    $loanDurationMonths = $loanApplication->loan_duration_months;
    $monthlyAmount = $loanApplication->repayment_amount_per_month;
    $gracePeriodDays = $loanApplication->loanSetting->grace_period_days ?? 0;

    // First installment = 1 month after start date
    $currentInstallmentDate = $startDate->copy()->addMonth();

    for ($i = 1; $i <= $loanDurationMonths; $i++) {
        $installmentDate = $currentInstallmentDate->copy();

        // Add grace period only to last installment
        if ($i === $loanDurationMonths) {
            $installmentDate->addDays($gracePeriodDays);
        }

        $repaymentSchedule[] = [
            'installment' => $i,
            'date' => $installmentDate->format('d-m-Y'),
            'amount' => round($monthlyAmount, 2),
        ];

        $currentInstallmentDate->addMonth();
    }

    return view('admin.loan.loan_application.invoice', compact('loanApplication', 'repaymentSchedule'));
}


// public function downloadInvoice(LoanApplication $loanApplication)
// {
//     $repaymentSchedule = [];

//     $startDate = Carbon::parse($loanApplication->repayment_start_date);
//     $endDate = Carbon::parse($loanApplication->repayment_end_date);
//     $monthlyAmount = $loanApplication->repayment_amount_per_month;

//     $currentDate = $startDate->copy();
//     while ($currentDate <= $endDate) {
//         $repaymentSchedule[] = [
//             'date' => $currentDate->format('d-m-Y'),
//             'amount' => $monthlyAmount,
//         ];
//         $currentDate->addMonth();
//     }

//     // Generate PDF using Spatie Laravel-PDF
//     return Pdf::view('admin.loan.loan_application.invoice_modal', compact('loanApplication', 'repaymentSchedule'))
//         ->format('a4')
//         ->name('loan-invoice-' . $loanApplication->id . '.pdf')
//         ->download(); // Forces download with the specified filename
// }
public function downloadInvoice(LoanApplication $loanApplication)
{
    $repaymentSchedule = [];

    $startDate = Carbon::parse($loanApplication->repayment_start_date);
    $loanDurationMonths = $loanApplication->loan_duration_months;
    $monthlyAmount = $loanApplication->repayment_amount_per_month;
    $gracePeriodDays = $loanApplication->loanSetting->grace_period_days ?? 0;

    $currentInstallmentDate = $startDate->copy()->addMonth();

    for ($i = 1; $i <= $loanDurationMonths; $i++) {
        $installmentDate = $currentInstallmentDate->copy();

        if ($i === $loanDurationMonths) {
            $installmentDate->addDays($gracePeriodDays);
        }

        $repaymentSchedule[] = [
            'installment' => $i,
            'date' => $installmentDate->format('d-m-Y'),
            'amount' => round($monthlyAmount, 2),
        ];

        $currentInstallmentDate->addMonth();
    }

    return Pdf::view('admin.loan.loan_application.invoice_modal', compact('loanApplication', 'repaymentSchedule'))
        ->withBrowsershot(function (Browsershot $browsershot) {
            $browsershot
                ->setNodeBinary('C:/Program Files/nodejs/node.exe')
                ->setChromePath('C:/Program Files/Google/Chrome/Application/chrome.exe');
        })
        ->format('a4')
        ->name('loan-invoice-' . $loanApplication->id . '.pdf')
        ->download();
}

public function monthlyLoan(Request $request)
{
    // Get all approved loans in the current month
    $month = $request->month ?? now()->format('m');
    $year = $request->year ?? now()->format('Y');

    $loans = LoanApplication::with('user', 'loanSetting')
        ->where('status', 'Approved')
        ->whereMonth('approval_date', $month)
        ->whereYear('approval_date', $year)
        ->latest()
        ->get();

    return view('admin.loan.loan_application.monthly_loan', compact('loans', 'month', 'year'));
}


public function show(LoanApplication $loanApplication)
{
    // Prepare repayment schedule
    $repaymentSchedule = [];
    $startDate = Carbon::parse($loanApplication->repayment_start_date);
    $loanDurationMonths = $loanApplication->loan_duration_months;
    $monthlyAmount = $loanApplication->repayment_amount_per_month;
    $gracePeriodDays = $loanApplication->loanSetting->grace_period_days ?? 0;

    $currentInstallmentDate = $startDate->copy()->addMonth();

    for ($i = 1; $i <= $loanDurationMonths; $i++) {
        $installmentDate = $currentInstallmentDate->copy();
        if ($i === $loanDurationMonths) {
            $installmentDate->addDays($gracePeriodDays);
        }
        $repaymentSchedule[] = [
            'installment' => $i,
            'date' => $installmentDate->format('d-m-Y'),
            'amount' => round($monthlyAmount, 2),
        ];
        $currentInstallmentDate->addMonth();
    }

    return view('admin.loan.loan_application.show', compact('loanApplication', 'repaymentSchedule'));
}

}