@extends('admin.layouts.layout')
@section('title', 'Add Loan Purpose')
@section('pagetitle', 'Add Loan Purpose')

@section('admin')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('loan-purposes.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Purpose Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" checked>
                    <label for="is_active" class="form-check-label">Active</label>
                </div>
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('loan-purposes.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
