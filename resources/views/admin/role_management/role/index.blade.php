@extends('admin.layouts.layout')

@section('title', 'Roles')
@section('admin')
@section('pagetitle', Role)

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ __('messages.Roles') }}</h4>
                    @can('view create role button')
                        <a href="{{ route('role.create') }}" class="btn btn-primary btn-sm">+</a>
                    @endcan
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

                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
<script>
    const roleUrl = "{{ route('role.list') }}";
</script>
