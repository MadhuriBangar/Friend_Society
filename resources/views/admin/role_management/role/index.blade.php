@extends('admin.layouts.layout')

@section('title', 'Roles')
@section('admin')
@section('pagetitle', 'Role')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Roles</h4>

                    <a href="{{ route('role.create') }}" class="btn btn-primary btn-sm">+</a>

                </div>
                <div class="card-body mt-3">
                    {{-- @livewire('permission-table') --}}
                    <table class="table table-bordered table-striped roleList">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $role)
                                <tr>
                                    <td>{{ $role->id }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        <a href="{{ route('role.permissions', $role->id) }}"
                                            class="btn btn-sm btn-primary">
                                            Add / Edit Role Permission
                                        </a>
                                        <a href="{{ route('role.edit', $role->id) }}" class="btn btn-sm btn-warning"><i
                                                class="bi bi-pencil-square"></i></a>

                                        <a href="javascript:void(0);" class="btn btn-sm btn-danger delete-role"
                                            data-url="{{ route('role.delete', $role->id) }}">
                                            <i class="bi bi-trash3-fill"></i>
                                        </a>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No roles found.</td>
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
        const deleteButtons = document.querySelectorAll('.delete-role');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const url = this.dataset.url;

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to delete route
                        window.location.href = url;
                    }
                });
            });
        });
    });
</script>
