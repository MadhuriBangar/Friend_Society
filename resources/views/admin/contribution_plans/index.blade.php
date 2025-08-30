@extends('admin.layouts.layout')

@section('title', 'Contribution plans')
@section('admin')
@section('pagetitle', 'Contribution plans')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Contribution Plans</h4>
        <a href="{{ route('admin.contribution-plans.create') }}" class="btn btn-primary">Add New Plan</a>
    </div>
    <div class="card-body">


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Plan Name</th>
                    <th>Amount</th>
                    <th>Duration</th>
                    <th>Due Day of Month</th>
                    <th>Grace Period</th>
                    <th>Penalty/Day</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->plan_name }}</td>
                        <td>{{ number_format($plan->monthly_amount) }} ₹</td>
                        <td>{{ $plan->duration_months . ' ' . $plan->duration_unit }}</td>
                        <td>{{ $plan->due_day }}</td>
                        <td>{{ $plan->grace_period }} day</td>
                        <td>{{ number_format($plan->penalty_per_day) }} ₹</td>
                        <td><span
                                class="badge bg-{{ $plan->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($plan->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.contribution-plans.edit', $plan->id) }}"
                                class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.contribution-plans.destroy', $plan->id) }}" method="POST"
                                style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this plan?')"><i
                                        class="bi bi-trash3-fill"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
