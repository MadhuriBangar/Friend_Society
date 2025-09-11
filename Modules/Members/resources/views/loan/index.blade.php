@extends('members::layouts.master')

@section('title', 'My Loan Applications')
@section('pagetitle', 'My Loan Applications')

@section('member')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>My Loan Applications</h4>
            <a href="{{ route('member.loan.create') }}" class="btn btn-sm btn-primary">+ Apply Loan</a>
        </div>
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Loan Name</th>

                        <th>Amount</th>

                        <th>Duration</th>
                        {{-- <th>Start Date</th>
                        <th>End Date</th> --}}
                        <th>Monthly EMI</th>
                        <th>Status</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loanApplications as $loan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $loan->loanSetting->loan_name ?? '-' }}</td>

                            <td>{{ number_format($loan->loan_amount, 2) }} ₹</td>


                            <td>{{ $loan->loan_duration_months }} months</td>
                            {{-- <td>{{ $loan->repayment_start_date ? \Carbon\Carbon::parse($loan->repayment_start_date)->format('d-m-Y') : '-' }}
                            </td>
                            <td>{{ $loan->repayment_end_date ? \Carbon\Carbon::parse($loan->repayment_end_date)->format('d-m-Y') : '-' }}
                            </td> --}}

                            <td>{{ number_format($loan->repayment_amount_per_month, 2) }} ₹</td>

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
                            <td>
                                {{-- Latest remark --}}
                                {{ $loan->statuses()->latest('action_date')->first()->remarks ?? '-' }}
                            </td>
                            <td>
                                <a href="{{ route('member.loan.show', $loan->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No loan applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
