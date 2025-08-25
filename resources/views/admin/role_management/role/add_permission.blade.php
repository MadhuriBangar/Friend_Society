@extends('admin.layouts.layout')

@section('title', 'Roles')
@section('admin')
@section('pagetitle', Role)

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">{{ __('messages.Role') }} {{ $role->name }}</h4>
                    </div>

                    <div style="min-width: 250px;">
                        <input type="text" id="permissionSearch" class="form-control"
                            placeholder="Search Permissions...">
                    </div>

                    <div>
                        <a href="{{ route('role.list') }}" class="btn btn-primary btn-sm">{{ __('messages.Back') }}</a>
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
                                <h4 class="mb-0">{{ __('messages.Permission') }}</h4>
                            </div>
                        </div>


                        <div class="row" id="permissionList">
                            @foreach ($permissions as $permission)
                                <div class="col-md-2 permission-item">
                                    <input type="checkbox" name="permission[]" value="{{ $permission->name }}"
                                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                    <span class="permission-label">{{ $permission->name }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-center mb-3">
                            <button type="submit" class="btn btn-primary btn-sm">{{ __('messages.Update') }}</button>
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
        const searchInput = document.getElementById('permissionSearch');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                let searchTerm = this.value.toLowerCase();
                let items = document.querySelectorAll('.permission-item');

                items.forEach(function(item) {
                    let label = item.querySelector('.permission-label').innerText.toLowerCase();
                    if (label.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
