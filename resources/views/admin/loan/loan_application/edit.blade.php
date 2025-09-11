@extends('admin.layouts.layout')
@section('title', 'Loan Application')
@section('pagetitle', 'Edit Loan Application')

@section('admin')
    <div class="container mt-5">
        <h1>Edit Loan Application</h1>
        <form action="{{ route('loan-application.update', $loanApplication->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Member --}}
                <div class="col-md-6 mb-3">
                    <label for="user_id" class="form-label">Member <span class="text-danger">*</span></label>
                    <select name="user_id" id="user_id" class="form-control">
                        <option value="">Select Member</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ $loanApplication->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Loan Type --}}
                <div class="col-md-6 mb-3">
                    <label for="loan_setting_id" class="form-label">Loan Type <span class="text-danger">*</span></label>
                    <select name="loan_setting_id" id="loan_setting_id" class="form-control">
                        <option value="">Select Loan Type</option>
                        @foreach ($loanSettings as $setting)
                            <option value="{{ $setting->id }}"
                                {{ $loanApplication->loan_setting_id == $setting->id ? 'selected' : '' }}>
                                {{ $setting->loan_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('loan_setting_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Loan Amount --}}
                <div class="col-md-6 mb-3">
                    <label for="loan_amount" class="form-label">Loan Amount <span class="text-danger">*</span></label>
                    <input type="number" name="loan_amount" id="loan_amount" class="form-control" step="0.01"
                        value="{{ $loanApplication->loan_amount }}">
                    @error('loan_amount')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Loan Purpose --}}
                <div class="col-md-6 mb-3">
                    <label for="loan_purpose_id" class="form-label">Loan Purpose <span class="text-danger">*</span></label>
                    <select name="loan_purpose_id" id="loan_purpose_id" class="form-control">
                        <option value="">Select Purpose</option>
                        @foreach ($loanPurposes as $purpose)
                            <option value="{{ $purpose->id }}"
                                {{ $loanApplication->loan_purpose_id == $purpose->id ? 'selected' : '' }}>
                                {{ $purpose->name }}
                            </option>
                        @endforeach
                        <option value="other" {{ $loanApplication->other_purpose ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('loan_purpose_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Other Purpose --}}
                <div class="col-md-6 mb-3 {{ $loanApplication->other_purpose ? '' : 'd-none' }}" id="otherPurposeWrapper">
                    <label for="other_purpose" class="form-label">Other Purpose</label>
                    <input type="text" name="other_purpose" id="other_purpose" class="form-control" maxlength="255"
                        value="{{ $loanApplication->other_purpose }}" placeholder="Enter other purpose">
                    @error('other_purpose')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Loan Duration --}}
                <div class="col-md-6 mb-3">
                    <label for="loan_duration_months" class="form-label">Loan Duration (Months) <span
                            class="text-danger">*</span></label>
                    <input type="number" name="loan_duration_months" id="loan_duration_months" class="form-control"
                        value="{{ $loanApplication->loan_duration_months }}">
                    @error('loan_duration_months')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Repayment Start Date --}}
                <div class="col-md-6 mb-3">
                    <label for="repayment_start_date" class="form-label">Repayment Start Date <span
                            class="text-danger">*</span></label>
                    <input type="date" name="repayment_start_date" id="repayment_start_date" class="form-control"
                        value="{{ $loanApplication->repayment_start_date }}">
                    @error('repayment_start_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Repayment End Date --}}
                <div class="col-md-6 mb-3">
                    <label for="repayment_end_date" class="form-label">Repayment End Date <span
                            class="text-danger">*</span></label>
                    <input type="date" name="repayment_end_date" id="repayment_end_date" class="form-control"
                        value="{{ $loanApplication->repayment_end_date }}">
                    @error('repayment_end_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Monthly Repayment --}}
                <div class="col-md-6 mb-3">
                    <label for="repayment_amount_per_month" class="form-label">Monthly Repayment Amount <span
                            class="text-danger">*</span></label>
                    <input type="number" name="repayment_amount_per_month" id="repayment_amount_per_month"
                        class="form-control" step="0.01" value="{{ $loanApplication->repayment_amount_per_month }}">
                    @error('repayment_amount_per_month')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Notes --}}
                <div class="col-md-12 mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="4">{{ $loanApplication->notes }}</textarea>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary" id="submitBtn">Update Application</button>
                <a href="{{ route('loan-application.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loanPurposeSelect = document.getElementById('loan_purpose_id');
            const otherPurposeWrapper = document.getElementById('otherPurposeWrapper');

            function toggleOtherPurpose() {
                if (loanPurposeSelect.value === 'other') {
                    otherPurposeWrapper.classList.remove('d-none');
                } else {
                    otherPurposeWrapper.classList.add('d-none');
                    document.getElementById('other_purpose').value = '';
                }
            }

            loanPurposeSelect.addEventListener('change', toggleOtherPurpose);
            toggleOtherPurpose(); // initialize on load
        });
    </script>
@endsection
