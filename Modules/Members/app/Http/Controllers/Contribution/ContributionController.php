<?php

namespace Modules\Members\Http\Controllers\Contribution;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contribution;
use App\Models\contribution_plans;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Mail\ContributionReceiptMail;
use Illuminate\Support\Facades\Mail;
 use Illuminate\Support\Facades\Log; 


class ContributionController extends Controller
{
    /**
     * Show all contributions of the logged-in member
     */
    public function index()
    {
        $contributions = Contribution::with('plan')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('members::contribution.index', compact('contributions'));
    }

    /**
     * Show form to create a new contribution
     */
    public function create()
    {
        $plan1 = contribution_plans::findOrFail(1);
        $plan2 = contribution_plans::findOrFail(2);

        // ✅ Count contributions in Plan 1
        $plan1Count = Contribution::where('user_id', Auth::id())
            ->where('plan_id', $plan1->id)
            ->count();

        if ($plan1Count >= $plan1->duration_months) {
            $plan = $plan2;
        } else {
            $plan = $plan1;
        }

        return view('members::contribution.create', compact('plan'));
    }

    /**
     * Store a new contribution
     */
   public function store(Request $request)
{
    $request->validate([
        'month'     => 'required|integer|between:1,12',
        'year'      => 'required|integer',
        'paid_date' => 'nullable|date',
    ]);

    $plan1 = contribution_plans::findOrFail(1);
    $plan2 = contribution_plans::findOrFail(2);

    // ✅ Decide which plan user is in
    $plan1Count = Contribution::where('user_id', Auth::id())
        ->where('plan_id', $plan1->id)
        ->count();

    $plan = $plan1Count >= $plan1->duration_months ? $plan2 : $plan1;

    // ✅ Check duplicate contribution
    $exists = Contribution::where('user_id', Auth::id())
        ->where('month', $request->month)
        ->where('year', $request->year)
        ->exists();

    if ($exists) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['month' => 'Contribution for this month and year already exists.']);
    }

    // ✅ Calculate due date
    $monthDate = Carbon::create($request->year, $request->month, 1);
    $dueDate = $monthDate->copy()->day(
        min($plan->due_day, $monthDate->daysInMonth)
    );

    $penalty = 0;
    $status = 'pending';

    if ($request->filled('paid_date')) {
        $paidDate = Carbon::parse($request->paid_date);
        $graceDate = $dueDate->copy()->addDays($plan->grace_period);

        if ($paidDate->gt($graceDate)) {
            $daysLate = $graceDate->diffInDays($paidDate);
            $penalty = $daysLate * $plan->penalty_per_day;
            $status = 'late';
        } else {
            $status = 'paid';
        }
    }

    // ✅ Save contribution
    $contribution = Contribution::create([
        'user_id'        => Auth::id(),
        'plan_id'        => $plan->id,
        'amount'         => $plan->monthly_amount,
        'month'          => $request->month,
        'year'           => $request->year,
        'due_date'       => $dueDate->toDateString(),
        'paid_date'      => $request->paid_date,
        'status'         => $status,
        'penalty_amount' => max(0, $penalty),
    ]);

    // ✅ Send email receipt
    try {
        Mail::to(Auth::user()->email)->send(new ContributionReceiptMail($contribution));
    } catch (\Exception $e) {
        Log::error('Contribution receipt mail failed: ' . $e->getMessage());
    }

    return redirect()->route('member.contributions.index')
        ->with('success', 'Contribution added successfully. A receipt has been sent to your email.');
}


    /**
     * Show single contribution
     */
    public function show($id)
    {
        $contribution = Contribution::where('user_id', Auth::id())->findOrFail($id);
        return view('members::contribution.show', compact('contribution'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $contribution = Contribution::where('user_id', Auth::id())
            ->with('plan')
            ->findOrFail($id);

        return view('members::contribution.edit', compact('contribution'));
    }

    /**
     * Update contribution
     */
    public function update(Request $request, $id)
    {
        $contribution = Contribution::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'amount'    => 'required|numeric|min:0',
            'month'     => 'required|integer|between:1,12',
            'year'      => 'required|integer',
            'paid_date' => 'nullable|date',
        ]);

        $plan = contribution_plans::findOrFail($contribution->plan_id);

        $monthDate = Carbon::create($request->year, $request->month, 1);
        $dueDate = $monthDate->copy()->day(
            min($plan->due_day, $monthDate->daysInMonth)
        );

        $penalty = 0;
        $status = $contribution->status;

        if ($request->filled('paid_date')) {
            $paidDate = Carbon::parse($request->paid_date);
            $graceDate = $dueDate->copy()->addDays($plan->grace_period);

            if ($paidDate->gt($graceDate)) {
                $daysLate = $paidDate->diffInDays($graceDate);
                $penalty = $daysLate * $plan->penalty_per_day;
                $status = 'late';
            } else {
                $status = 'paid';
            }
        }

        $contribution->update([
            'amount'         => $request->amount,
            'month'          => $request->month,
            'year'           => $request->year,
            'due_date'       => $dueDate->toDateString(),
            'paid_date'      => $request->paid_date,
            'status'         => $status,
            'penalty_amount' => $penalty,
        ]);

        return redirect()->route('member.contributions.index')
            ->with('success', 'Contribution updated successfully.');
    }

    /**
     * Delete contribution
     */
    public function destroy($id)
    {
        $contribution = Contribution::where('user_id', Auth::id())->findOrFail($id);
        $contribution->delete();

        return redirect()->route('member.contributions.index')
            ->with('success', 'Contribution deleted successfully.');
    }


    // history 
    public function history()
    {
        $user = Auth::user();

        // Get contributions grouped by plan
        $contributions = Contribution::with('plan')
            ->where('user_id', $user->id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->groupBy('plan.plan_name'); 
return view('members::contribution.history', compact('contributions'));

    }
}
