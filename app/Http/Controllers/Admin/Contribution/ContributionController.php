<?php 

namespace App\Http\Controllers\Admin\Contribution;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contribution;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\contribution_plans;
use Carbon\Carbon;

class ContributionController extends Controller
{
    public function index()
    {
        $contributions = Contribution::with(['user', 'plan'])->latest()->paginate(10);
        return view('admin.contributions.index', compact('contributions'));
    }

    public function create()
    {
        $memberRoleId = 2;

        $users = User::whereHas('roles', function ($q) use ($memberRoleId) {
            $q->where('id', $memberRoleId);
        })->get();

        $plans = contribution_plans::where('status', 'active')->get();
        return view('admin.contributions.create', compact('users','plans'));
    }
public function store(Request $request)
{
   $request->validate([
    'user_id'   => 'required|exists:users,id',
    'plan_id'   => 'required|exists:contribution_plans,id',
    'amount'    => 'required|numeric|min:0',
    'month'     => 'required|integer|between:1,12',
    'year'      => 'required|integer',
    'status'    => 'required',
    'paid_date' => 'nullable|date',
], [
    'user_id.required' => 'The Member field is required.',
    'plan_id.required' => 'The Contribution Plan field is required.',
    'amount.required'  => 'The Amount field is required.',
    'month.required'   => 'The Month field is required.',
    'year.required'    => 'The Year field is required.',
    'status.required'  => 'The Status field is required.',
    'paid_date.date'   => 'The Paid Date must be a valid date.',
]);


    $plan =contribution_plans::findOrFail($request->plan_id);

    // ✅ Clamp due_date inside month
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


    Contribution::create([
        'user_id'        => $request->user_id,
        'plan_id'        => $request->plan_id,
        'amount'         => $request->amount,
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


}
