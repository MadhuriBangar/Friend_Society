@extends('admin.layouts.layout')
@section('title', 'Loan Details')
@section('pagetitle', 'Loan Details')
@section('admin')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Loan Details</h4>
            <a href="{{ route('loan-application.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th>Name</th>
                        <td>{{ $loanApplication->user->name ?? 'N/A' }}</td>
                        <th>Email</th>
                        <td>{{ $loanApplication->user->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $loanApplication->user->phone ?? 'N/A' }}</td>
                        <th>Loan Type</th>
                        <td>{{ $loanApplication->loanSetting->loan_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Loan Amount</th>
                        <td>{{ number_format($loanApplication->loan_amount, 2) }} ₹</td>
                        <th>Purpose</th>
                        <td>
                            {{ $loanApplication->purpose->name ?? 'N/A' }}
                            @if ($loanApplication->other_purpose)
                                ({{ $loanApplication->other_purpose }})
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Duration</th>
                        <td>{{ $loanApplication->loan_duration_months }}
                            {{ $loanApplication->loanSetting->repayment_duration_unit ?? 'months' }}</td>
                        <th>Monthly Repayment</th>
                        <td>{{ number_format($loanApplication->repayment_amount_per_month, 2) }} ₹</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{{ $loanApplication->status }}</td>
                        <th>Approved By</th>
                        <td>{{ $loanApplication->approvedBy->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Approval Date</th>
                        <td>{{ $loanApplication->approval_date ? \Carbon\Carbon::parse($loanApplication->approval_date)->format('d M Y') : '-' }}
                        </td>
                        <th>Rejection Date</th>
                        <td>
                            @php $rejectedStatus = $loanApplication->latestRejectedStatus(); @endphp
                            {{ $rejectedStatus?->action_date ? \Carbon\Carbon::parse($rejectedStatus->action_date)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                </tbody>
            </table>


            <hr>
            <h5>Repayment Schedule</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Installment</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($repaymentSchedule as $installment)
                        <tr>
                            <td>{{ $installment['installment'] }}</td>
                            <td>{{ $installment['date'] }}</td>
                            <td>{{ number_format($installment['amount'], 2) }} ₹</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


@endsection
