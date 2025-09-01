@extends('admin.layouts.layout')

@section('title', 'Contribution Receipt')
@section('admin')
@section('pagetitle', 'Contribution Receipt')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Contribution Receipt</h4>
        <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <tbody>

                    <tr>
                        <th>Name</th>
                        <td>{{ $contribution->user->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td>{{ $contribution->user->phone }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $contribution->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Plan Applied</th>
                        <td>{{ $contribution->plan->plan_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>{{ number_format($contribution->amount, 2) }} ₹</td>
                    </tr>
                    <tr>
                        <th>Penalty</th>
                        <td>{{ number_format($contribution->penalty_amount, 2) }} ₹</td>
                    </tr>
                    <tr>
                        <th>Total Amount</th>
                        <td>{{ number_format($contribution->amount + $contribution->penalty_amount, 2) }} ₹</td>
                    </tr>
                    <tr>
                        <th>Month</th>
                        <td>{{ \Carbon\Carbon::createFromDate(null, $contribution->month, 1)->format('F') }}</td>
                    </tr>
                    <tr>
                        <th>Year</th>
                        <td>{{ $contribution->year }}</td>
                    </tr>
                    <tr>
                        <th>Due Date</th>
                        <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Paid Date</th>
                        <td>{{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d/m/Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span
                                class="badge bg-{{ $contribution->status == 'paid' ? 'success' : ($contribution->status == 'late' ? 'danger' : 'warning') }}">
                                {{ ucfirst($contribution->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ \Carbon\Carbon::parse($contribution->created_at)->format('d/m/Y') }}</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <button onclick="window.print()" class="btn btn-success">
                <i class="bi bi-printer"></i> Print Receipt
            </button>
        </div>
    </div>
</div>

@endsection
