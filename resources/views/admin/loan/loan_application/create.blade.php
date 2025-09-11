@extends('admin.layouts.layout')
@section('title', 'Loan Application')
@section('pagetitle', 'Loan Application')

@section('admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Create Loan Application</h4>
            <a href="{{ route('loan-application.index') }}" class="btn btn-secondary">Back</a>
        </div>

        <div class="card-body">
            <form id="loanApplicationForm" action="{{ route('loan-application.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="user_id" class="form-label">Member <span class="text-danger">*</span></label>
                        <select name="user_id" id="user_id" class="form-control">
                            <option value="">--Select Member--</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" data-email="{{ $user->email }}"
                                    data-phone="{{ $user->phone }}">{{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="member_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="member_email" class="form-control" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="member_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                        <input type="text" id="member_phone" class="form-control" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="loan_setting_id" class="form-label">Loan Type <span class="text-danger">*</span></label>
                        <select name="loan_setting_id" id="loan_setting_id" class="form-control">
                            <option value="">--Select Loan Type--</option>
                            @foreach ($loanSettings as $setting)
                                <option value="{{ $setting->id }}"
                                    data-duration="{{ $setting->repayment_duration_months }}"
                                    data-grace_period="{{ $setting->grace_period_days }}">
                                    {{ $setting->loan_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('loan_setting_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="loan_amount" class="form-label">Loan Amount <span class="text-danger">*</span></label>
                        <input type="number" name="loan_amount" id="loan_amount" class="form-control" step="0.01">
                        @error('loan_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="loan_purpose_id" class="form-label">Loan Purpose <span
                                class="text-danger">*</span></label>
                        <select name="loan_purpose_id" id="loan_purpose_id" class="form-control">
                            <option value="">--Select Purpose--</option>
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
                        <label for="other_purpose" class="form-label">Other Purpose</label>
                        <input type="text" name="other_purpose" id="other_purpose" class="form-control" maxlength="255"
                            placeholder="Enter other purpose">
                        @error('other_purpose')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="loan_duration_months" class="form-label">Loan Duration (Months) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="loan_duration_months" id="loan_duration_months" class="form-control"
                            readonly>
                        @error('loan_duration_months')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="repayment_start_date" class="form-label">Repayment Start Date <span
                                class="text-danger">*</span></label>
                        <input type="date" name="repayment_start_date" id="repayment_start_date" class="form-control"
                            readonly>
                        @error('repayment_start_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="repayment_end_date" class="form-label">Repayment End Date <span
                                class="text-danger">*</span></label>
                        <input type="date" name="repayment_end_date" id="repayment_end_date" class="form-control"
                            readonly>
                        @error('repayment_end_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="repayment_amount_per_month" class="form-label">Monthly Repayment Amount <span
                                class="text-danger">*</span></label>
                        <input type="number" name="repayment_amount_per_month" id="repayment_amount_per_month"
                            class="form-control" step="0.01" readonly>
                        @error('repayment_amount_per_month')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="4"></textarea>
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-center gap-2">
                    <button type="submit" id="submitBtn" name="action" value="save" class="btn btn-primary">
                        Save Only
                    </button>
                    <button type="button" id="saveInvoiceBtn" class="btn btn-success">Save & Preview Invoice</button>
                    <a href="{{ route('loan-application.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const userSelect = $('#user_id');
        const emailInput = $('#member_email');
        const phoneInput = $('#member_phone');
        const submitBtn = $('#submitBtn');
        const loanPurposeSelect = $('#loan_purpose_id');
        const otherPurposeWrapper = $('#otherPurposeWrapper');
        const loanAmountInput = $('#loan_amount');
        const loanDurationInput = $('#loan_duration_months');
        const repaymentStartInput = $('#repayment_start_date');
        const repaymentEndInput = $('#repayment_end_date');
        const monthlyRepaymentInput = $('#repayment_amount_per_month');
        const loanSelect = $('#loan_setting_id');
        const form = $('#loanApplicationForm');

        // Show/hide "Other Purpose"
        loanPurposeSelect.change(function() {
            if (this.value === 'other') {
                otherPurposeWrapper.removeClass('d-none');
            } else {
                otherPurposeWrapper.addClass('d-none');
                $('#other_purpose').val('');
            }
        });

        // When member changes
        userSelect.change(function() {
            const selectedOption = userSelect.find(':selected');
            emailInput.val(selectedOption.data('email') || '');
            phoneInput.val(selectedOption.data('phone') || '');

            const userId = userSelect.val();
            submitBtn.prop('disabled', !userId); // Enable only if user selected

            if (userId) {
                // Check eligibility via AJAX
                $.get('/loan-application/check-eligibility/' + userId)
                    .done(function(response) {
                        if (!response.eligible) {
                            alert('This member is NOT eligible for a loan. Must complete Plan 1.');
                            submitBtn.prop('disabled', true);
                        } else {
                            submitBtn.prop('disabled', false);
                        }
                    })
                    .fail(function() {
                        alert('Error checking eligibility.');
                        submitBtn.prop('disabled', true);
                    });
            }
        });

        // Loan repayment calculations
        function updateRepaymentFields() {
            const amount = parseFloat(loanAmountInput.val());
            const duration = parseInt(loanDurationInput.val());
            const selectedOption = loanSelect.find(':selected');
            const gracePeriod = parseInt(selectedOption.data('grace_period')) || 0;

            if (!amount || !duration) return;

            const today = new Date();
            const startDate = new Date(today);
            startDate.setDate(startDate.getDate() + 1);

            const endDate = new Date(startDate);
            endDate.setMonth(endDate.getMonth() + duration);
            endDate.setDate(endDate.getDate() + gracePeriod - 1);

            repaymentStartInput.val(startDate.toISOString().slice(0, 10));
            repaymentEndInput.val(endDate.toISOString().slice(0, 10));
            monthlyRepaymentInput.val((amount / duration).toFixed(2));
        }

        loanAmountInput.on('input', updateRepaymentFields);
        loanDurationInput.on('input', updateRepaymentFields);

        // When loan type changes, update duration
        loanSelect.change(function() {
            const selectedOption = loanSelect.find(':selected');
            loanDurationInput.val(selectedOption.data('duration') || '');
            updateRepaymentFields();
        });

        // Handle "Save & Preview Invoice" - Preview first via AJAX
        $('#saveInvoiceBtn').click(function(e) {
            e.preventDefault();

            // Validate form client-side (basic)
            if (!userSelect.val() || !loanSelect.val() || !loanAmountInput.val()) {
                alert('Please fill required fields.');
                return;
            }

            const formData = form.serialize() + '&action=preview';

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.html) {
                        // Append modal to body
                        $('body').append(response.html);
                        const modal = new bootstrap.Modal(document.getElementById(
                            'invoiceModal'));
                        modal.show();

                        // Handle Confirm & Save button in modal
                        $('#confirmSaveInvoiceBtn').off('click').on('click', function() {
                            // Submit for save via AJAX
                            const saveFormData = form.serialize() + '&action=save';
                            $.ajax({
                                url: form.attr('action'),
                                type: 'POST',
                                data: saveFormData,
                                dataType: 'json',
                                success: function(saveResponse) {
                                    if (saveResponse.success) {
                                        modal.hide();
                                        alert(saveResponse.message);
                                        window.location.href =
                                            saveResponse.redirect;
                                    } else {
                                        alert(saveResponse.error ||
                                            'Save failed.');
                                    }
                                },
                                error: function(xhr) {
                                    console.error('Save Error:', xhr);
                                    alert(
                                        'Error saving loan. Check console.'
                                    );
                                }
                            });
                        });

                        // Handle modal close (optional: delete pending if closed without save)
                        $('#invoiceModal').on('hidden.bs.modal', function() {
                            // Optionally delete the pending loan here via another AJAX DELETE
                            // But for simplicity, you can clean up manually or via a cron job for old 'Pending' records
                            $(this).remove();
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Preview Error:', xhr);
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMsg = '';
                        for (let field in errors) {
                            errorMsg += errors[field].join('<br>') + '<br>';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: errorMsg,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'An error occurred during preview. Please check console.',
                            confirmButtonColor: '#3085d6'
                        });
                    }
                }

            });
        });

        // "Save Only" remains as normal form submit
    });
</script>>
