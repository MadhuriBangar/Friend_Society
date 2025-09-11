@extends('admin.layouts.layout')

@section('title', 'Users')
@section('admin')
@section('pagetitle', 'User')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">User</h4>
                    <div>
                        <a href="{{ route('admin.contributions.create') }}" class="btn btn-primary btn-sm me-1">
                            Add Contribution
                        </a>
                        <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                            Add User
                        </a>
                    </div>
                </div>

                <div class="card-body mt-3">


                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone No</th>
                                <th>Email</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Total Contribution</th>
                                <th>Active Loans</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if ($user->roles->isNotEmpty())
                                            @foreach ($user->roles as $role)
                                                <span class="badge bg-info text-dark">{{ $role->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No Role</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($user->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @elseif ($user->status == 2)
                                            <span class="badge bg-secondary">Inactive</span>
                                        @elseif ($user->status == 3)
                                            <span class="badge bg-danger">Suspended</span>
                                        @else
                                            <span class="badge bg-dark">Unknown</span>
                                        @endif
                                    </td>

                                    <td>{{ $user->contributions->count() }}</td>
                                    <td>{{ $user->loanApplications->count() }}</td>

                                    <td>
                                        {{-- <a href="{{ route('admin.contributions.create') }}"
                                            class="btn btn-sm btn-success">
                                            <i class="bi bi-plus-circle"></i>
                                        </a> --}}


                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning"><i
                                                class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('user.delete', $user->id) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>



                                        <a href="{{ route('user.history', $user->id) }}" class="btn btn-info btn-sm"
                                            title="View Contribution History">
                                            <i class="bi bi-card-list"></i>
                                        </a>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No users found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function(e) {
                e.preventDefault();
                let form = this.closest("form");

                Swal.fire({
                    title: "Are you sure?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
