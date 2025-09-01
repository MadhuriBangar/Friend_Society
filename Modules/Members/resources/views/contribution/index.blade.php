@extends('members::layouts.master')

@section('title', 'My contributions')
@section('pagetitle', 'My Contributions')
@section('member')

    <div class="card">
        <div class="card-header">
            <h4>My Contributions</h4>
            <a href="{{ route('member.contributions.create') }}" class="btn btn-success float-end">
                <i class="bi bi-plus-circle"></i> Add Contribution
            </a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>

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
                        @forelse ($contributions as $index => $contribution)
                            <tr>
                                <td>{{ $loop->iteration + ($contributions->currentPage() - 1) * $contributions->perPage() }}
                                </td>

                                <td>{{ number_format($contribution->amount, 2) }} ₹</td>
                                <td>{{ \Carbon\Carbon::createFromDate(null, $contribution->month, 1)->format('F') }}</td>
                                <td>{{ $contribution->year }}</td>
                                <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d/m/Y') }}</td>
                                <td>{{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $contribution->status === 'paid' ? 'success' : ($contribution->status === 'late' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                                <td>{{ number_format($contribution->penalty_amount, 2) }} ₹</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('member.contributions.show', $contribution->id) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('member.contributions.edit', $contribution->id) }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('member.contributions.destroy', $contribution->id) }}"
                                        method="POST" class="d-inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this contribution?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">No contributions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $contributions->links() }}
            </div>
        </div>
    </div>

@endsection
