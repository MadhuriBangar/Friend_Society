@extends('admin.layouts.layout')

@section('title', 'Contribution')
@section('admin')
@section('pagetitle', 'Contribution')

<div class="card">
    <div class="card-header">
        <h4>Contributions</h4>
        <a href="{{ route('admin.contributions.create') }}" class="btn btn-success float-end">Add Contribution</a>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <h5>Contribution Details</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Amount</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                            <th>Penalty</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contributions as $contribution)
                            <tr>
                                <td>{{ $contribution->id }}</td>
                                <td>{{ $contribution->user->name ?? 'N/A' }}</td>
                                <td>{{ $contribution->amount }} ₹</td>
                                <td>{{ \Carbon\Carbon::createFromDate(null, $contribution->month, 1)->format('F') }}
                                </td>


                                <td>{{ $contribution->year }}</td>
                                <td>{{ $contribution->due_date }}</td>
                                <td>{{ $contribution->paid_date ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $contribution->status == 'paid' ? 'success' : ($contribution->status == 'late' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                                <td>{{ $contribution->penalty_amount }} ₹</td>
                                <td class="text-nowrap">

                                    <a href="{{ route('admin.contributions.edit', $contribution->id) }}"
                                        class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i></a>
                                    <a
                                        href="{{ route('admin.contributions.destroy', $contribution->id) }}"class="btn btn-danger btn-sm"><i
                                            class="bi bi-trash3-fill"></i></a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $contributions->links() }}
            </div>


        </div>
    </div>
</div>
@endsection
