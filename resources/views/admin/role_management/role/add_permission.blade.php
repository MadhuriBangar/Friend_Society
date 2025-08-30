@extends('admin.layouts.layout')

@section('title', 'Roles')
@section('admin')
@section('pagetitle', 'Role')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">Role {{ $role->name }}</h4>
                    </div>

                    <div style="min-width: 250px;">
                        <input type="text" id="permissionSearch" class="form-control"
                            placeholder="Search Permissions...">
                    </div>

                    <div>
                        <a href="{{ route('role.list') }}" class="btn btn-primary btn-sm">Back</a>
                    </div>
                </div>


                <div class="card-body mt-3">
                    <form action="{{ route('role.updatePermissions', $role->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        @error('permission')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror

                        <div class="text-center mb-4">
                            <div class="border rounded p-2 d-inline-block bg-light shadow-sm">
                                <h4 class="mb-0">Permission</h4>
                            </div>
                        </div>


                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle">
                                <thead>
                                    <tr>
                                        <th>Permission name</th>
                                        @foreach ($allActions as $action)
                                            <th>{{ $action }}</th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($permissionGroups as $group => $actions)
                                        <tr>
                                            <td class="text-capitalize">{{ $group }}</td>
                                            @foreach ($allActions as $action)
                                                <td>
                                                    @if (isset($actions[$action]))
                                                        <div
                                                            class="form-check form-switch d-flex justify-content-center">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-toggle"
                                                                data-permission-id="{{ $actions[$action]->id }}"
                                                                data-role-id="{{ $role->id }}"
                                                                {{ in_array($actions[$action]->id, $rolePermissions) ? 'checked' : '' }}>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>



                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.permission-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', function() {
                let roleId = this.dataset.roleId;
                let permissionId = this.dataset.permissionId;
                let checked = this.checked;

                fetch(`/roles/${roleId}/toggle-permission`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            permission_id: permissionId,
                            checked: checked
                        })
                    })

                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            alert('Something went wrong!');
                            this.checked = !checked; // revert checkbox state if failed
                        }
                    })
                    .catch(() => {
                        alert('Server error!');
                        this.checked = !checked;
                    });
            });
        });
    });
</script>
