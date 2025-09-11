@extends('admin.layouts.layout')

@section('title', 'Permissions')
@section('admin')
@section('pagetitle', 'Permission List')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Permissions</h4>
                    <a href="{{ route('permission.create') }}" class="btn btn-primary btn-sm">
                        Create New
                    </a>
                </div>

                <div class="card-body mt-3">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Permission Name</th>

                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $key => $permission)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $permission->name }}</td>

                                    <td>
                                        <a href="{{ route('permission.edit', $permission->id) }}"
                                            class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>

                                        <a href="javascript:void(0);" class="btn btn-danger btn-sm delete-permission"
                                            data-id="{{ $permission->id }}">
                                            <i class="bi bi-trash3-fill"></i>
                                        </a>

                                        <!-- Hidden form for delete -->
                                        <form id="delete-form-{{ $permission->id }}"
                                            action="{{ route('permission.delete', $permission->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No Permissions Found</td>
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
        const deleteButtons = document.querySelectorAll('.delete-permission');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;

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
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            });
        });
    });
</script>
