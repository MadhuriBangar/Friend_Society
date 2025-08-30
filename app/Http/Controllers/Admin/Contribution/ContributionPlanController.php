<?php

namespace App\Http\Controllers\Admin\Contribution;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\contribution_plans;


class ContributionPlanController extends Controller
{
    public function index()
    {
        $plans = contribution_plans::latest()->get();
        return view('admin.contribution_plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.contribution_plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_name'       => 'required|string|max:255',
            'monthly_amount'  => 'required|numeric|min:0',
            'duration_months' => 'nullable|integer|min:1',
             'duration_unit'   => 'required',
            'due_day'         => 'required|integer|min:1|max:31',
            'grace_period'    => 'required|integer|min:1',
            'penalty_per_day' => 'required|numeric|min:0',
            'status'          => 'required|in:active,inactive',
        ]);

        contribution_plans::create($request->all());

        return redirect()->route('admin.contribution-plans.index')
                         ->with('success', 'Contribution Plan created successfully.');
    }

    public function edit($id)
    {
        $plan = contribution_plans::findOrFail($id);
        return view('admin.contribution_plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = contribution_plans::findOrFail($id);

        $request->validate([
            'plan_name'       => 'required|string|max:255',
            'monthly_amount'  => 'required|numeric|min:0',
            'duration_months' => 'nullable|integer|min:0',
             'duration_unit'   => 'required',
            'due_day'         => 'required|integer|min:1|max:28',
            'grace_period'    => 'required|integer|min:0',
            'penalty_per_day' => 'required|numeric|min:0',
            'status'          => 'required|in:active,inactive',
        ]);

        $plan->update($request->all());

        return redirect()->route('admin.contribution-plans.index')
                         ->with('success', 'Contribution Plan updated successfully.');
    }

    public function destroy($id)
    {
        $plan = contribution_plans::findOrFail($id);
        $plan->delete();

        return redirect()->route('admin.contribution-plans.index')
                         ->with('success', 'Contribution Plan deleted successfully.');
    }
}
