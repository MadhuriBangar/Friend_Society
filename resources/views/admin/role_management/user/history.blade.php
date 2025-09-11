@extends('admin.layouts.layout')

@section('title', 'Contribution History')
@section('admin')
@section('pagetitle', 'Contribution History of ' . $user->name)

<div class="container mt-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Contribution History: {{ $user->name }}</h4>
            <a href="{{ route('users.list') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Users
            </a>
        </div>

        <div class="card-body">
            @if ($contributions->isEmpty())
                <p class="text-center text-muted">No contributions found for this member.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Plan Name</th>
                                <th>Amount</th>
                                <th>Penalty</th>
                                <th>Penalty Days </th>
                                <th>Total</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Due Date</th>
                                <th>Paid Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contributions as $contribution)
                                @php
                                    $penaltyDays = 0;

                                    // Only calculate penalty for late contributions
                                    if ($contribution->status === 'late' && $contribution->paid_date) {
                                        $due = \Carbon\Carbon::parse($contribution->due_date)->startOfDay();
                                        $paid = \Carbon\Carbon::parse($contribution->paid_date)->startOfDay();

                                        if ($paid->gt($due)) {
                                            $penaltyDays = $paid->diffInDays($due); // always positive
                                        }
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration + ($contributions->currentPage() - 1) * $contributions->perPage() }}
                                    </td>
                                    <td>{{ $contribution->plan->plan_name ?? 'N/A' }}</td>
                                    <td>{{ number_format($contribution->amount, 2) }} ₹</td>
                                    <td>{{ number_format($contribution->penalty_amount, 2) }} ₹</td>
                                    <td>{{ $penaltyDays }}</td>
                                    <td>{{ number_format($contribution->amount + $contribution->penalty_amount, 2) }} ₹
                                    </td>
                                    <td>{{ \Carbon\Carbon::createFromDate(null, $contribution->month, 1)->format('F') }}
                                    </td>
                                    <td>{{ $contribution->year }}</td>
                                    <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d/m/Y') }}</td>
                                    <td>{{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $contribution->status === 'paid' ? 'success' : 'danger' }}">
                                            {{ ucfirst($contribution->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    <h4>Active Loans</h4>

                    @php
                        $activeLoans = $user->loanApplications()->where('status', 'Approved')->get();
                    @endphp

                    @if ($activeLoans->isEmpty())
                        <p class="text-center text-muted">No active loans for this member.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Loan Name</th>
                                        <th>Purpose</th>
                                        <th>Amount</th>
                                        <th>Duration</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Repayment amount per month</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activeLoans as $loan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $loan->loanSetting->loan_name ?? '-' }}</td>
                                            <td>{{ $loan->purpose?->name ?? ($loan->other_purpose ?? '-') }}</td>

                                            <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                                            <td>{{ $loan->loan_duration_months }} months</td>
                                            <td>{{ $loan->repayment_start_date ? \Carbon\Carbon::parse($loan->repayment_start_date)->format('d-m-Y') : '-' }}
                                            </td>
                                            <td>{{ $loan->repayment_end_date ? \Carbon\Carbon::parse($loan->repayment_end_date)->format('d-m-Y') : '-' }}
                                            </td>
                                            <td>₹{{ number_format($loan->repayment_amount_per_month, 2) }}</td>
                                            <td>
                                                <span class="badge bg-success">{{ $loan->status }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>


            @endif
        </div>
    </div>
</div>

@endsection
