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

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Plan Apply</th>
                            <th>Amount</th>
                            <th>Penalty</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Total Contribution Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contributions as $contribution)
                            <tr>
                                <td>{{ $loop->iteration + ($contributions->currentPage() - 1) * $contributions->perPage() }}
                                </td>
                                <td>{{ $contribution->user->name ?? 'N/A' }}</td>
                                <td>{{ $contribution->plan->plan_name ?? 'N/A' }}</td>
                                <td>{{ $contribution->amount }} ₹</td>
                                <td>{{ $contribution->penalty_amount }} ₹</td>
                                <td>{{ \Carbon\Carbon::createFromDate(null, $contribution->month, 1)->format('F') }}
                                </td>


                                <td>{{ $contribution->year }}</td>
                                <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d/m/Y') }}</td>
                                <td>
                                    {{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d/m/Y') : '-' }}
                                </td>

                                <td>{{ number_format($contribution->amount + $contribution->penalty_amount, 2) }} ₹
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $contribution->status == 'paid' ? 'success' : ($contribution->status == 'late' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                                <td class="text-nowrap">

                                    <a href="{{ route('admin.contributions.show', $contribution->id) }}"
                                        class="btn btn-sm btn-primary" title="view Contribution">
                                        <i class="bi bi-eye"></i>
                                    </a>


                                    <a href="{{ route('admin.contributions.edit', $contribution->id) }}"
                                        class="btn btn-warning btn-sm" title="Edit Contribution"><i
                                            class="bi bi-pencil-square"></i></a>

                                    <form action="{{ route('admin.contributions.destroy', $contribution->id) }}"
                                        method="POST" style="display:inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this contribution?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            title="Delete Contribution">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>

                                    <!-- View all transactions for this user -->
                                    <a href="{{ route('user.history', $contribution->user->id) }}"
                                        class="btn btn-info btn-sm" title="View Contribution History">
                                        <i class="bi bi-card-list"></i>
                                    </a>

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
