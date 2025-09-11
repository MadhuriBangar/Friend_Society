@extends('members::layouts.master')

@section('title', 'Loan Details')
@section('pagetitle', 'Loan Details')

@section('member')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Loan Details</h4>
            <a href="{{ route('member.loan.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Loan Name</th>
                    <td>{{ $loan->loanSetting->loan_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Loan Purpose</th>
                    <td>{{ $loan->loanPurpose->name ?? $loan->other_purpose }}</td>
                </tr>
                <tr>
                    <th>Amount</th>
                    <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                </tr>
                <tr>
                    <th>Duration</th>
                    <td>{{ $loan->loan_duration_months }} months</td>
                </tr>

                @if ($loan->status === 'Approved')
                    <tr>
                        <th>Repayment Start Date</th>
                        <td>{{ $loan->repayment_start_date ? \Carbon\Carbon::parse($loan->repayment_start_date)->format('d-m-Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Repayment End Date</th>
                        <td>{{ $loan->repayment_end_date ? \Carbon\Carbon::parse($loan->repayment_end_date)->format('d-m-Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Repayment Amount per Month</th>
                        <td>{{ $loan->repayment_amount_per_month ? '₹' . number_format($loan->repayment_amount_per_month, 2) : '-' }}
                        </td>
                    </tr>
                @endif

                <tr>
                    <th>Status</th>
                    <td>
                        @php
                            $badgeClass = match ($loan->status) {
                                'Pending' => 'bg-warning text-dark',
                                'Approved' => 'bg-success',
                                'Rejected' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $loan->status }}</span>
                    </td>
                </tr>

                @if ($loan->status === 'Approved')
                    <tr>
                        <th>Approved By</th>
                        <td>{{ $loan->approvedBy->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Approval Date</th>
                        <td>{{ $loan->approval_date ? \Carbon\Carbon::parse($loan->approval_date)->format('d-m-Y') : '-' }}
                        </td>
                    </tr>
                @endif

                @if ($loan->statuses->isNotEmpty())
                    <tr>
                        <th>Status History / Remarks</th>
                        <td>
                            <ul>
                                @foreach ($loan->statuses as $status)
                                    <li>
                                        <strong>{{ $status->status }}</strong> by
                                        {{ $status->action_by ? \App\Models\User::find($status->action_by)->name : 'System' }}
                                        on {{ \Carbon\Carbon::parse($status->action_date)->format('d-m-Y ') }}
                                        @if ($status->remarks)
                                            - {{ $status->remarks }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endif

                <tr>
                    <th>Created At</th>
                    <td>{{ $loan->created_at->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Updated At</th>
                    <td>{{ $loan->updated_at->format('d-m-Y') }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
