<?php 

namespace App\Http\Controllers\Admin\Contribution;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contribution;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\contribution_plans;
use Carbon\Carbon;
use App\Exports\MonthlyContributionExport;
use Maatwebsite\Excel\Facades\Excel;


class ContributionController extends Controller
{
    public function index()
    {
        $contributions = Contribution::with(['user', 'plan'])->latest()->paginate(10);
        return view('admin.contributions.index', compact('contributions'));
    }

   public function create()
{
    $memberRoleId = 2; // Member role
    $plan1 = contribution_plans::find(1); // Plan 1

    // Get members with role 'member' who have NOT completed Plan 1
    $users = User::whereHas('roles', function ($q) use ($memberRoleId) {
            $q->where('id', $memberRoleId);
        })
        ->get()
        ->filter(function ($user) use ($plan1) {
            // Count contributions done for Plan 1
            $contributionCount = Contribution::where('user_id', $user->id)
                ->where('plan_id', $plan1->id)
                ->count();

            // Show only if Plan 1 is not fully completed
            return $contributionCount < $plan1->duration_months;
        });

    $plans = contribution_plans::where('status', 'active')->get();

    return view('admin.contributions.create', compact('users','plans'));
}

public function store(Request $request)
{
    $request->validate([
        'user_id'   => 'required|exists:users,id',
        'month'     => 'required|integer|between:1,12',
        'year'      => 'required|integer',
        'paid_date' => 'nullable|date',
    ]);

    $plan1 = contribution_plans::findOrFail(1);
    $plan2 = contribution_plans::findOrFail(2);

    // ✅ Decide which plan user is in
    $plan1Count = Contribution::where('user_id', $request->user_id)
        ->where('plan_id', $plan1->id)
        ->count();

    if ($plan1Count >= $plan1->duration_months) {
        $plan = $plan2; // infinite thereafter
    } else {
        $plan = $plan1;
    }

    // ✅ Prevent contributions beyond plan duration (only if plan has fixed duration)
    if (!is_null($plan->duration_months)) {
        $planCount = Contribution::where('user_id', $request->user_id)
            ->where('plan_id', $plan->id)
            ->count();

        if ($planCount >= $plan->duration_months) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['plan_id' => 'Plan ' . $plan->plan_name . ' completed for this user.']);
        }
    }

    // ✅ Check duplicate contribution for same month+year for this user
    $exists = Contribution::where('user_id', $request->user_id)
        ->where('month', $request->month)
        ->where('year', $request->year)
        ->exists();

    if ($exists) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['month' => 'Contribution for this month and year already exists for this user.']);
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

    Contribution::create([
        'user_id'        => $request->user_id, // ✅ Correct user
        'plan_id'        => $plan->id,
        'amount'         => $plan->monthly_amount,
        'month'          => $request->month,
        'year'           => $request->year,
        'due_date'       => $dueDate->toDateString(),
        'paid_date'      => $request->paid_date,
        'status'         => $status,
        'penalty_amount' => max(0, $penalty),
    ]);

    return redirect()->route('admin.contributions.index')
        ->with('success', 'Contribution added successfully.');
}



    public function edit($id)
    {
        $contribution = Contribution::findOrFail($id);
        $users = User::all();
        $plans = contribution_plans::all();
        return view('admin.contributions.edit', compact('contribution', 'users','plans'));
    }
public function update(Request $request, $id)
{
    $contribution = Contribution::findOrFail($id);

    $request->validate([
        'user_id'   => 'required|exists:users,id',
        'amount'    => 'required|numeric|min:0',
        'month'     => 'required|integer|between:1,12',
        'year'      => 'required|integer',
        'status'    => 'required',
        'paid_date' => 'nullable|date',
    ]);

    $plan = contribution_plans::findOrFail($contribution->plan_id);

    // ✅ clamp due_date inside month
    $monthDate = Carbon::create($request->year, $request->month, 1);
    $dueDate = $monthDate->copy()->day(
        min($plan->due_day, $monthDate->daysInMonth)
    );

    $penalty = 0;
    $status = $request->status;

   if ($request->filled('paid_date')) {
    $paidDate = Carbon::parse($request->paid_date);
    $graceDate = $dueDate->copy()->addDays($plan->grace_period);

    if ($paidDate->greaterThan($graceDate)) {
        $daysLate = $graceDate->diffInDays($paidDate);
        $penalty  = $daysLate * $plan->penalty_per_day;
        $status   = 'late';
    } else {
        $status = 'paid'; 
    }
} else {
    $status = 'pending';



    }

    $contribution->update([
        'user_id'        => $request->user_id,
        'amount'         => $request->amount,
        'month'          => $request->month,
        'year'           => $request->year,
        'due_date'       => $dueDate,
        'paid_date'      => $request->paid_date,
        'status'         => $status,
        'penalty_amount' => $penalty,
    ]);

    return redirect()->route('admin.contributions.index')
                     ->with('success', 'Contribution updated successfully.');
}


    public function destroy($id)
    {
        $contribution = Contribution::findOrFail($id);
        $contribution->delete();

        return redirect()->route('admin.contributions.index')
                         ->with('success', 'Contribution deleted successfully.');
    }

    public function search(Request $request)
    {
        $search = $request->get('term', '');

        $users = User::role('member') // <-- Spatie Role filter
            ->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                  ->orWhere('email', 'LIKE', "%$search%");
            })
            ->limit(20)
            ->get();

        return response()->json($users);
    }
public function show($id)
{
    $contribution = Contribution::with(['user', 'plan'])->findOrFail($id);
    return view('admin.contributions.show', compact('contribution'));
}
public function history($user_id)
{
    $user = User::findOrFail($user_id);

    // Get all contributions of this user, with plan details
    $contributions = Contribution::with('plan')
                        ->where('user_id', $user_id)
                        ->latest()
                        ->paginate(10); // or get() if you don't want pagination

    return view('admin.contributions.history', compact('user', 'contributions'));
}
public function eligiblePlans($userId)
{
    $plan1 = contribution_plans::find(1);
    $plan2 = contribution_plans::find(2);

    $plan1Count = Contribution::where('user_id', $userId)
        ->where('plan_id', $plan1->id)
        ->count();

    $eligiblePlans = [];

    if ($plan1Count < $plan1->duration_months) {
        $eligiblePlans[] = $plan1;
    } else {
        $eligiblePlans[] = $plan2;
    }

    return response()->json($eligiblePlans);
}


// contribution History 
public function monthlyStatement(Request $request)
{
    $plans = contribution_plans::all();
    $years = Contribution::select('year')->distinct()->pluck('year');

    // Get all contributions with filters
    $contributions = Contribution::with(['user', 'plan'])
        ->when($request->plan, fn($q, $plan) => $q->where('plan_id', $plan))
        ->when($request->month, fn($q, $month) => $q->where('month', $month))
        ->when($request->year, fn($q, $year) => $q->where('year', $year))
        ->when($request->status, fn($q, $status) => $q->where('status', $status))
        ->when($request->user, fn($q, $user) => $q->whereHas('user', fn($q2) => $q2->where('name', 'LIKE', "%$user%")))
        ->get()
        ->groupBy(fn($item) => Carbon::parse($item->due_date)->format('Y-m'));

    // Calculate totals per month
    $monthlyTotals = [];
    foreach ($contributions as $month => $records) {
        $monthlyTotals[$month] = [
            'amount' => $records->sum('amount'),
            'penalty' => $records->sum('penalty_amount'),
            'total' => $records->sum(fn($c) => $c->amount + $c->penalty_amount),
        ];
    }

    return view('admin.contributions.monthly_statement', compact('contributions', 'monthlyTotals', 'plans', 'years'));
}
public function view($id)
{
    $contribution = Contribution::with(['user', 'plan'])->findOrFail($id);
    return view('admin.contributions.view', compact('contribution'));
}

public function exportMonthlyStatement(Request $request)
{
    $filters = $request->only(['plan','month','year','status','user']);

    return Excel::download(new MonthlyContributionExport($filters), 'monthly_contributions.xlsx');
}


}
