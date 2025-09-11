@extends('admin.layouts.layout')

@section('title', 'Contribution Details')
@section('pagetitle', 'Contribution Details')
@section('admin')

    <div class="container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-center w-100">{{ $contribution->plan->plan_name }}</h5>
                <a href="{{ route('admin.contributions.monthly-statement') }}"
                    class="btn btn-secondary btn-sm position-absolute end-0 me-3">Back</a>
            </div>
            <div class="card-body">

                <table class="table table-bordered">
                    <tbody>
                        {{-- Contributor Details --}}
                        <tr>
                            <th>Name</th>
                            <td>{{ $contribution->user->name }}</td>
                            <th>Phone</th>
                            <td>{{ $contribution->user->phone }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $contribution->user->email }}</td>
                            <th>Month-Year</th>
                            <td>{{ \Carbon\Carbon::create($contribution->year, $contribution->month, 1)->format('F Y') }}
                            </td>
                        </tr>

                        {{-- Dates --}}
                        <tr>
                            <th>Due Date</th>
                            <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d/m/Y') }}</td>
                            <th>Amount</th>
                            <td>₹{{ number_format($contribution->amount, 2) }}</td>
                        </tr>

                        {{-- Amounts --}}
                        <tr>
                            <th>Paid Date</th>
                            <td>{{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d/m/Y') : '-' }}
                            </td>

                            <th>Penalty</th>
                            <td>₹{{ number_format($contribution->penalty_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <th>status</th>
                            <td>{{ $contribution->status }}</td>
                            <th>Monthly Total</th>
                            <td colspan="3">
                                ₹{{ number_format($contribution->amount + $contribution->penalty_amount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection
