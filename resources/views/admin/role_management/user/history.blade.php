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
                                <tr>
                                    <td>{{ $loop->iteration + ($contributions->currentPage() - 1) * $contributions->perPage() }}
                                    </td>
                                    <td>{{ $contribution->plan->plan_name ?? 'N/A' }}</td>
                                    <td>{{ number_format($contribution->amount, 2) }} ₹</td>
                                    <td>{{ number_format($contribution->penalty_amount, 2) }} ₹</td>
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
                                            class="badge bg-{{ $contribution->status == 'paid' ? 'success' : ($contribution->status == 'late' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($contribution->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $contributions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
