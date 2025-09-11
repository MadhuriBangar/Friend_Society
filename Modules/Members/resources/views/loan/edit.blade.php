@extends('members::layouts.master')

@section('title', 'Edit Loan Application')
@section('pagetitle', 'Edit Loan Application')

@section('member')
    <div class="card">
        <div class="card-header">
            <h4>Edit Loan Application</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('member.loan.update', $loan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="loan_amount" class="form-label">Loan Amount</label>
                    <input type="number" name="loan_amount" id="loan_amount" class="form-control"
                        value="{{ old('loan_amount', $loan->loan_amount) }}">
                    @error('loan_amount')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control">{{ old('notes', $loan->notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('member.loan.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
