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
    ]);

    $plan = contribution_plans::findOrFail($request->plan_id);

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

        if ($paidDate->gt($graceDate)) {
            $daysLate = $paidDate->diffInDays($graceDate);
            $penalty = $daysLate * $plan->penalty_per_day;
            $status = 'late';
        }
    }

    Contribution::create([
        'user_id'        => $request->user_id,
        'plan_id'        => $request->plan_id,
        'amount'         => $request->amount,
        'month'          => $request->month,
        'year'           => $request->year,
        'due_date'       => $dueDate,
        'paid_date'      => $request->paid_date,
        'status'         => $status,
        'penalty_amount' => $penalty,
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

      if ($paidDate->gt($graceDate)) {
    $daysLate = $paidDate->diffInDays($graceDate);
    $penalty = abs($daysLate * $plan->penalty_per_day); // always positive
    $status = 'late';
}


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
}
