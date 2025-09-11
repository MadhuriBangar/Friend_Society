@extends('admin.layouts.layout')

@section('title', 'Monthly Loan Statement')
@section('pagetitle', 'Monthly Loan Applications')

@section('admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Monthly Loan Applications</h4>
            <form class="d-flex" method="GET" action="{{ route('loan.monthly') }}">
                <input type="month" name="month" value="{{ $year }}-{{ $month }}" class="form-control me-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body">
            @if ($loans->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Loan Purpose </th>
                            <th>Amount</th>
                            <th>Duration</th>
                            <th>Approved On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $loan->user->name }}</td>
                                <td>{{ $loan->user->phone }}</td>
                                <td>{{ $loan->user->email }}</td>
                                <td>{{ $loan->purpose?->name ?? ($loan->other_purpose ?? '-') }}</td>

                                <td>₹{{ number_format($loan->loan_amount, 2) }}</td>
                                <td>{{ $loan->loan_duration_months }} months</td>
                                <td>{{ \Carbon\Carbon::parse($loan->approval_date)->format('d M Y') }}</td>
                                <td>
                                    {{ $loan->loan_application_statuses?->sortByDesc('id')->first()?->status ?? ($loan->status ?? '-') }}
                                </td>



                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No loans issued for this month.</p>
            @endif
        </div>
    </div>
@endsection
