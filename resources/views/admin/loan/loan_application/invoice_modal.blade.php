<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Loan Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4>Loan Invoice for {{ $loanApplication->user->name }} (ID: {{ $loanApplication->id ?? 'Preview' }})
                </h4>
                <p><strong>Loan Amount:</strong> {{ number_format($loanApplication->loan_amount ?? 0, 2) }} ₹</p>
                <p><strong>Repayment Start Date:</strong>
                    {{ \Carbon\Carbon::parse($loanApplication->repayment_start_date)->format('d-m-Y') }}</p>
                <p><strong>Repayment End Date:</strong>
                    {{ \Carbon\Carbon::parse($loanApplication->repayment_end_date)->format('d-m-Y') }}</p>
                <p><strong>Monthly Installment:</strong>
                    {{ number_format($loanApplication->repayment_amount_per_month ?? 0, 2) }} ₹</p>

                <h5>Repayment Schedule</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Installment</th>
                            <th>Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($repaymentSchedule as $key => $repayment)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $repayment['date'] }}</td>
                                <td>{{ number_format($repayment['amount'], 2) }} ₹</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <a href="{{ $loanApplication->id ? route('loan-application.download-invoice', $loanApplication->id) : '#' }}"
                    class="btn btn-primary mt-2" target="_blank" {{ !$loanApplication->id ? 'disabled' : '' }}>
                    <i class="fa fa-download"></i> Download PDF Invoice
                </a>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="confirmSaveInvoiceBtn" class="btn btn-success">Confirm & Save</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" data-loan-id="{{ $loanApplication->id }}" style="display: none;">
