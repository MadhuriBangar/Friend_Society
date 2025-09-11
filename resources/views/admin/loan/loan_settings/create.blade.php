@extends('admin.layouts.layout')

@section('title', 'Loan Settings')
@section('pagetitle', 'Loan Settings')

@section('admin')
    <div class="card">
        <div class="card-header">
            <h4>Add Loan Setting</h4>
        </div>
        <div class="card-body">



            <form action="{{ route('loan-settings.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="loan_name" class="form-label">Loan Name <span class="text-danger">*</span></label>
                        <input type="text" name="loan_name" id="loan_name" class="form-control"
                            value="{{ old('loan_name') }}">
                        @error('loan_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="min_loan_amount" class="form-label">Min Loan Amount (₹) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="min_loan_amount" id="min_loan_amount" class="form-control"
                            value="{{ old('min_loan_amount') }}">
                        @error('min_loan_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="max_loan_amount" class="form-label">Max Loan Amount (₹) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="max_loan_amount" id="max_loan_amount" class="form-control"
                            value="{{ old('max_loan_amount') }}">
                        @error('max_loan_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="max_active_loans" class="form-label">Max Active Loan user/month<span
                                class="text-danger">*</span></label>
                        <input type="number" name="max_active_loans" id="max_active_loans" class="form-control"
                            value="{{ old('max_active_loans') }}">
                        @error('max_active_loans')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="reapplication_gap" class="form-label">Reapplication Gap <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="reapplication_gap_value" class="form-control"
                                value="{{ old('reapplication_gap_value') }}">
                            <select name="reapplication_gap_unit" class="form-select">
                                <option value="days" {{ old('reapplication_gap_unit') == 'days' ? 'selected' : '' }}>Days
                                </option>
                                <option value="months" {{ old('reapplication_gap_unit') == 'months' ? 'selected' : '' }}>
                                    Months</option>
                                <option value="years" {{ old('reapplication_gap_unit') == 'years' ? 'selected' : '' }}>
                                    Years</option>
                            </select>
                        </div>
                        @error('reapplication_gap_value')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @error('reapplication_gap_unit')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="repayment_duration" class="form-label">Repayment Duration(Installments) <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="repayment_duration_value" class="form-control"
                                value="{{ old('repayment_duration_value') }}">
                            <select name="repayment_duration_unit" class="form-select">
                                <option value="days" {{ old('repayment_duration_unit') == 'days' ? 'selected' : '' }}>
                                    Days</option>
                                <option value="months" {{ old('repayment_duration_unit') == 'months' ? 'selected' : '' }}>
                                    Months</option>
                                <option value="years" {{ old('repayment_duration_unit') == 'years' ? 'selected' : '' }}>
                                    Years</option>
                            </select>
                        </div>
                        @error('repayment_duration_value')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @error('repayment_duration_unit')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="grace_period_days" class="form-label">Grace Period (Days) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="grace_period_days" id="grace_period_days" class="form-control"
                            value="{{ old('grace_period_days', $loanSetting->grace_period_days ?? '') }}">
                        @error('grace_period_days')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="penalty_per_day" class="form-label">Penalty per Day (₹) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="penalty_per_day" id="penalty_per_day" class="form-control"
                            step="0.01" value="{{ old('penalty_per_day', $loanSetting->penalty_per_day ?? '') }}">
                        @error('penalty_per_day')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                </div>


                <!-- Centered Save & Cancel buttons -->
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-success me-2">Save</button>
                    <a href="{{ route('loan-settings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
@endsection
