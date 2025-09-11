<?php

namespace Modules\Members\Http\Controllers\Loan;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Members\App\Models\LoanApplication;
use App\Models\LoanSetting;
use App\Models\LoanPurpose;
use App\Models\loan_application_statuses;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loanApplications = LoanApplication::with(['loanSetting', 'loanPurpose'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

       return view('members::loan.index', compact('loanApplications'));

    }


    /**
     * Show the form for creating a new resource.
     */
  public function create()
    {
        $loanSettings = LoanSetting::where('status', 'active')->get();
        $loanPurposes = LoanPurpose::where('is_active', 1)->get();

      return view('members::loan.create', compact('loanSettings', 'loanPurposes'));
    }
    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $validated = $request->validate([
        'loan_setting_id' => 'required|exists:loan_settings,id',
        'loan_purpose_id' => 'required_unless:other_purpose,!=,null',
        'other_purpose' => 'required_if:loan_purpose_id,other', 
        'loan_amount' => 'required|numeric|min:0',
        'loan_duration_months' => 'nullable|integer|min:1',
        'notes' => 'nullable|string',
        'accept_terms' => 'accepted',
    ]);

    $loanSetting = LoanSetting::findOrFail($request->loan_setting_id);

    // Validate loan amount
    if ($request->loan_amount < $loanSetting->min_loan_amount || $request->loan_amount > $loanSetting->max_loan_amount) {
        return back()->withInput()->withErrors([
            'loan_amount' => "Loan amount must be between {$loanSetting->min_loan_amount} and {$loanSetting->max_loan_amount}."
        ]);
    }

    // Default duration
    $loanDurationMonths = (int) ($request->loan_duration_months ?? $loanSetting->repayment_duration_months);

    if ($loanDurationMonths > $loanSetting->repayment_duration_months) {
        return back()->withInput()->withErrors([
            'loan_duration_months' => "Loan duration cannot exceed {$loanSetting->repayment_duration_months} months."
        ]);
    }

    // Purpose check
    if ($request->loan_purpose_id === 'other') {
        $validated['loan_purpose_id'] = null;
        $validated['other_purpose'] = $request->other_purpose;
    }

    $validated['user_id'] = Auth::id();
    $validated['status'] = 'Pending'; // Superadmin must approve
    $validated['repayment_amount_per_month'] = null; 
    $validated['repayment_start_date'] = null;
    $validated['repayment_end_date'] = null;
    $validated['terms_accepted'] = $request->has('accept_terms') ? 1 : 0;

    // ✅ Save loan
    $loan = LoanApplication::create($validated);

    // ✅ Save initial status log
   
    loan_application_statuses::create([
        'loan_application_id' => $loan->id,
        'status' => 'Pending',
        'action_by' => Auth::id(), // applicant
        'action_date' => now(),
        'remarks' => 'Loan submitted by user',
    ]);

    return redirect()->route('member.loan.index')
        ->with('success', 'Loan application submitted successfully! Please wait for approval.');
}



    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $loan = LoanApplication::where('user_id', Auth::id())->findOrFail($id);

       return view('members::loan.show', compact('loan'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('members::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * 
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}


    public function terms()
{
    return view('members::loan.terms');
}

}
