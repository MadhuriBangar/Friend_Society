@extends('admin.layouts.layout')

@section('title', 'Contribution')
@section('pagetitle', 'Monthly Contribution Statements')
@section('admin')

    <div class="container">
        <div class="card mb-4">
            <div class="card-body">
                <br>
                <h5 class="text-center mb-4">Monthly Contribution Statements/History</h5>

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('admin.contributions.monthly-statement') }}">
                    <div class="border p-3 mb-4">
                        <div class="row g-3 mb-0">
                            <div class="col-md-2">
                                <label for="plan" class="form-label">Plan</label>
                                <select name="plan" id="plan" class="form-select">
                                    <option value="">All Plans</option>
                                    @foreach ($plans as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ request('plan') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->plan_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="month" class="form-label">Month</label>
                                <select name="month" id="month" class="form-select">
                                    <option value="">All Months</option>
                                    @foreach (range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="year" class="form-label">Year</label>
                                <select name="year" id="year" class="form-select">
                                    <option value="">All Years</option>
                                    @foreach ($years as $y)
                                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">All</option>
                                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid
                                    </option>
                                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late
                                    </option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="user" class="form-label">User</label>
                                <input type="text" name="user" id="user" class="form-control"
                                    value="{{ request('user') }}" placeholder="User name">
                            </div>

                            <div class="col-md-1 align-self-end">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>

                            <div class="col-md-1 align-self-end">
                                <a href="{{ route('admin.contributions.monthly-statement.export', request()->query()) }}"
                                    class="btn btn-secondary w-100">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- Summary Section --}}


                {{-- Contributions Table --}}
                <div class="table-responsive" style="max-height:600px; overflow:auto;">
                    <table class="table table-bordered table-striped">
                        <thead class="table">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Plan</th>
                                <th>Month-Year</th>
                                <th>Amount</th>
                                <th>Penalty</th>
                                <th>Monthly Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = 1; @endphp
                            @foreach ($contributions as $month => $records)
                                @foreach ($records as $c)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $c->user->name }}</td>
                                        <td>{{ $c->plan->plan_name }}</td>
                                        <td>{{ \Carbon\Carbon::create($c->year, $c->month, 1)->format('F Y') }}</td>
                                        <td>₹{{ number_format($c->amount, 2) }}</td>
                                        <td>₹{{ number_format($c->penalty_amount, 2) }}</td>
                                        <td>₹{{ number_format($c->amount + $c->penalty_amount, 2) }}</td>
                                        <td>{{ ucfirst($c->status) }}</td>
                                        <td>
                                            <a href="{{ route('admin.contributions.view', $c->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

@endsection
