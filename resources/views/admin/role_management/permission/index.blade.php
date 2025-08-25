@extends('admin.layouts.layout')

@section('title', 'Permissions')
@section('admin')
@section('pagetitle', __('messages.Permission List'))

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Permissions</h4>
                    <a href="{{ route('permission.create') }}" class="btn btn-primary btn-sm">
                        {{ __('messages.Create New') }}
                    </a>
                </div>

                <div class="card-body mt-3">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Permission Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $key => $permission)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('permission.edit', $permission->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('permission.destroy', $permission->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this permission?')">
                                                Delete
                                            </button>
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

                    {{-- Pagination (if using paginate in controller) --}}
                    <div class="d-flex justify-content-center">
                        {!! $permissions->links() !!}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
