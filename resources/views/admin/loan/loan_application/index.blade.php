@extends('admin.layouts.layout')
@section('title', 'Loan Applications')
@section('pagetitle', 'Loan Applications')
@section('admin')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Loan Applications</h4>
            <a href="{{ route('loan-application.create') }}" class="btn btn-primary btn-sm">+ New Loan</a>
        </div>
        <div class="card-body">
            @php
                use App\Models\User;
                use Carbon\Carbon;
            @endphp

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Loan Type</th>
                            <th>Loan Amount</th>

                            <th> Loan Duration</th>
                            <th>Monthly Repayment Amount</th>
                            <th>Status</th>
                            <th>Approved By</th>
                            <th>Approval Date</th>
                            <th>Rejected By</th>
                            <th>Rejection Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loanApplications as $index => $loan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $loan->user->name ?? 'N/A' }}</td>
                                <td>{{ $loan->loanSetting->loan_name ?? 'N/A' }}</td>
                                <td>{{ number_format($loan->loan_amount, 2) }} ₹</td>

                                <td>{{ $loan->loan_duration_months }}
                                    {{ $loan->loanSetting->repayment_duration_unit ?? '' }}</td>

                                <td>
                                    @if ($loan->repayment_amount_per_month)
                                        {{ number_format($loan->repayment_amount_per_month, 2) }} ₹
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $loan->status == 'Approved' ? 'success' : ($loan->status == 'Rejected' ? 'danger' : 'warning') }}">
                                        {{ $loan->status }}
                                    </span>
                                </td>
                                <td>{{ $loan->approvedBy->name ?? '-' }}</td>
                                <td>{{ $loan->approval_date ? \Carbon\Carbon::parse($loan->approval_date)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    @php $rejectedStatus = $loan->latestRejectedStatus(); @endphp
                                    {{ $rejectedStatus?->action_by ? App\Models\User::find($rejectedStatus->action_by)->name : '-' }}
                                </td>
                                <td>{{ $rejectedStatus?->action_date ? \Carbon\Carbon::parse($rejectedStatus->action_date)->format('d M Y') : '-' }}
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('loan-application.show', $loan->id) }}" class="btn btn-sm btn-info"
                                        title="View Loan Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <form action="{{ route('loan-application.destroy', $loan->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure to delete this loan?')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center">No loan applications found.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>
    </div>

@endsection
