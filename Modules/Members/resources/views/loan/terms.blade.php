@extends('members::layouts.master')

@section('title', 'Loan Terms & Conditions')
@section('pagetitle', 'Loan Terms & Conditions')

@section('member')
    <div class="card">
        <div class="card-header">
            <h4>FRIENDS SOCIETY – LOAN TERMS & CONDITIONS</h4>
        </div>
        <div class="card-body">
            <ol>
                <li><strong>Eligibility:</strong> Only active members of the Friends Society are eligible to apply for
                    loans.</li>
                <li><strong>Loan Amount:</strong> The amount requested must be within the approved limits as defined by
                    policy.</li>
                <li><strong>Repayment:</strong> Loans must be repaid in equal monthly installments within the agreed
                    repayment period.</li>
                <li><strong>Grace Period:</strong> A grace period of a few days may apply as per loan type. After that,
                    penalties apply.</li>
                <li><strong>Default:</strong> Failure to repay installments on time may affect your membership and loan
                    eligibility.</li>
                <li><strong>Purpose:</strong> Members must declare the purpose of the loan. Misuse will result in
                    disciplinary action.</li>
                <li><strong>Declaration:</strong> Members must provide true and accurate information when applying.</li>
            </ol>

            <!-- Agreement Checkbox -->
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" id="agreeCheckbox">
                <label class="form-check-label" for="agreeCheckbox">
                    I have read and agree to the Terms & Conditions
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4">
                <a href="{{ route('member.loan.create') }}" id="proceedBtn" class="btn btn-primary disabled"
                    aria-disabled="true">
                    Proceed to Loan Application
                </a>
                <a href="{{ route('member.loan.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const agreeCheckbox = document.getElementById('agreeCheckbox');
            const proceedBtn = document.getElementById('proceedBtn');

            agreeCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    proceedBtn.classList.remove('disabled');
                    proceedBtn.removeAttribute('aria-disabled');
                } else {
                    proceedBtn.classList.add('disabled');
                    proceedBtn.setAttribute('aria-disabled', 'true');
                }
            });
        });
    </script>
@endsection
