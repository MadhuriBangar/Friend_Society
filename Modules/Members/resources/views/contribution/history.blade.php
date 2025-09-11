@extends('members::layouts.master')

@section('title', 'My contributions History')
@section('pagetitle', 'My Contributions History')
@section('member')

    <div class="container">


        @foreach ($contributions as $planName => $records)
            <div class="card mb-4">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Plan Applied</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Paid Date</th>
                                <th>Penalty</th>
                                <th>Monthly Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $planTotalAmount = 0;
                                $planTotalPenalty = 0;
                                $planTotalMonthly = 0;
                            @endphp

                            @foreach ($records as $c)
                                @php
                                    $monthlyTotal = $c->amount + $c->penalty_amount;
                                    $planTotalAmount += $c->amount;
                                    $planTotalPenalty += $c->penalty_amount;
                                    $planTotalMonthly += $monthlyTotal;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $planName }}</td>
                                    <td>{{ \Carbon\Carbon::createFromDate($c->year, $c->month, 1)->format('F') }}</td>
                                    <td>{{ $c->year }}</td>
                                    <td>{{ number_format($c->amount, 2) }} ₹</td>
                                    <td>{{ \Carbon\Carbon::parse($c->due_date)->format('d/m/Y') }}</td>
                                    <td>{{ $c->paid_date ? \Carbon\Carbon::parse($c->paid_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>{{ number_format($c->penalty_amount, 2) }} ₹</td>
                                    <td>{{ number_format($monthlyTotal, 2) }} ₹</td>
                                    <td>
                                        @if ($c->status === 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @elseif ($c->status === 'late')
                                            <span class="badge bg-warning text-dark">Late</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            {{-- Plan totals row --}}
                            <tr class="fw-bold table-info text-white">
                                <td colspan="4" class="text-end">Plan Total</td>
                                <td>{{ number_format($planTotalAmount, 2) }} ₹</td>
                                <td colspan="2"></td>
                                <td>{{ number_format($planTotalPenalty, 2) }} ₹</td>
                                <td>{{ number_format($planTotalMonthly, 2) }} ₹</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach


    </div>
@endsection
