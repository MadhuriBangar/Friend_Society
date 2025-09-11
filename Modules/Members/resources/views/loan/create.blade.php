@extends('members::layouts.master')

@section('title', 'Emergency Loan Application')
@section('pagetitle', 'Emergency Loan Application')

@section('member')
    <div class="card">
        <div class="card-header">
            <h4>FRIENDS SOCIETY – EMERGENCY LOAN APPLICATION FORM</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('member.loan.store') }}" method="POST">
                @csrf

                <!-- 1. Member Details -->
                <h5 class="mb-3">My Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="{{ Auth::user()->phone ?? 'N/A' }}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                    </div>
                </div>

                <!-- 2. Loan Details -->
                <h5 class="mt-4 mb-3">Loan Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Type <span class="text-danger">*</span></label>
                        <select name="loan_setting_id" id="loan_setting_id" class="form-control">
                            <option value="">-- Select Loan Type --</option>
                            @foreach ($loanSettings as $setting)
                                <option value="{{ $setting->id }}"
                                    data-duration="{{ $setting->repayment_duration_months }}">
                                    {{ $setting->loan_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('loan_setting_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Amount Requested <span class="text-danger">*</span></label>
                        <input type="number" name="loan_amount" id="loan_amount" class="form-control">
                        @error('loan_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Duration (Months)</label>
                        <input type="number" name="loan_duration_months" id="loan_duration_months" class="form-control"
                            readonly>
                        @error('loan_duration_months')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Purpose <span class="text-danger">*</span></label>
                        <select name="loan_purpose_id" id="loan_purpose_id" class="form-control">
                            <option value="">-- Select Purpose --</option>
                            @foreach ($loanPurposes as $purpose)
                                <option value="{{ $purpose->id }}">{{ $purpose->name }}</option>
                            @endforeach
                            <option value="other">Other</option>
                        </select>
                        @error('loan_purpose_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 d-none" id="otherPurposeWrapper">
                        <label class="form-label">Other Purpose</label>
                        <input type="text" name="other_purpose" id="other_purpose" class="form-control">
                    </div>
                </div>

                <!-- 4. Previous Loan History -->
                {{-- <h5 class="mt-4 mb-3">4. Previous Loan History</h5>
                <div class="mb-3">
                    <label>Have you taken a loan before?</label><br>
                    <input type="radio" name="previous_loan" value="yes"> Yes
                    <input type="radio" name="previous_loan" value="no" checked> No
                </div>
                <div class="row" id="previousLoanDetails" style="display:none;">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date of Last Loan</label>
                        <input type="date" name="last_loan_date" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Loan Amount</label>
                        <input type="number" name="last_loan_amount" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status of Repayment</label>
                        <input type="text" name="last_loan_status" class="form-control">
                    </div>
                </div> --}}

                <!-- Terms & Conditions Trigger -->
                <h5 class="mt-4 mb-3">Agreement</h5>
                <div class="mb-3">
                    <button type="button" class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#termsModal">
                        View & Accept Terms & Conditions
                    </button>
                </div>

                <!-- Hidden checkbox (validated on submit) -->
                <input type="checkbox" name="accept_terms" id="accept_terms" class="d-none">
                @error('accept_terms')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <!-- Submit + Cancel -->
                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-success">Submit Application</button>
                    <a href="{{ route('member.loan.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Terms & Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">FRIENDS SOCIETY – LOAN TERMS & CONDITIONS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ol>
                        <li><strong>Eligibility:</strong> Only active members of the Friends Society are eligible.</li>
                        <li><strong>Loan Amount:</strong> Must be within approved limits as per policy.</li>
                        <li><strong>Repayment:</strong> Loans must be repaid in equal monthly installments.</li>
                        <li><strong>Grace Period:</strong> A grace period applies; penalties start after that.</li>
                        <li><strong>Default:</strong> Failure to repay affects membership & eligibility.</li>
                        <li><strong>Purpose:</strong> Members must declare the correct purpose of the loan.</li>
                        <li><strong>Declaration:</strong> All information must be true and accurate.</li>
                    </ol>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="agreeInModal">
                        <label class="form-check-label" for="agreeInModal">
                            I have read and agree to these Terms & Conditions
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="acceptTermsBtn" class="btn btn-primary" disabled>Accept</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Show/hide "Other purpose"
            const loanPurposeSelect = document.getElementById('loan_purpose_id');
            const otherPurposeWrapper = document.getElementById('otherPurposeWrapper');
            loanPurposeSelect.addEventListener('change', function() {
                otherPurposeWrapper.classList.toggle('d-none', this.value !== 'other');
            });

            // Show/hide previous loan details
            const prevLoanRadios = document.querySelectorAll('input[name="previous_loan"]');
            const prevLoanDetails = document.getElementById('previousLoanDetails');
            prevLoanRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    prevLoanDetails.style.display = (this.value === 'yes') ? 'flex' : 'none';
                });
            });

            // Auto-fill loan duration
            const loanTypeSelect = document.getElementById('loan_setting_id');
            const durationInput = document.getElementById('loan_duration_months');
            loanTypeSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const duration = selectedOption.getAttribute('data-duration');
                durationInput.value = duration ? duration : '';
            });

            // Modal terms acceptance
            const agreeInModal = document.getElementById('agreeInModal');
            const acceptTermsBtn = document.getElementById('acceptTermsBtn');
            const acceptTermsCheckbox = document.getElementById('accept_terms');

            agreeInModal.addEventListener('change', function() {
                acceptTermsBtn.disabled = !this.checked;
            });

            acceptTermsBtn.addEventListener('click', function() {
                acceptTermsCheckbox.checked = true;
                const modal = bootstrap.Modal.getInstance(document.getElementById('termsModal'));
                modal.hide();
            });
        });
    </script>
@endsection
