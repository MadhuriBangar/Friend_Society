@extends('admin.layouts.layout')

@section('title', 'Approve/Reject Loans')
@section('pagetitle', 'Pending Loan Applications')

@section('admin')
    <div class="card">
        <div class="card-header">
            <h4>Pending Loan Applications</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Loan Setting</th>
                        <th>Purpose</th>
                        <th>Amount</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Applied On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td>{{ $app->id }}</td>
                            <td>{{ $app->user->name }}</td>
                            <td>{{ $app->user->phone }}</td>
                            <td>{{ $app->user->email }}</td>
                            <td>{{ $app->loanSetting->loan_name }}</td>
                            <td>{{ $app->purpose->name ?? $app->other_purpose }}</td>
                            <td>₹{{ number_format($app->loan_amount, 2) }}</td>
                            <td>{{ $app->loan_duration_months }} months</td>
                            <td><span class="badge bg-warning">{{ $app->status }}</span></td>
                            <td>{{ $app->created_at->format('d M Y') }}</td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm review-btn"
                                    data-id="{{ $app->id }}">
                                    Review & Approve
                                </button>
                                <button type="button" class="btn btn-danger btn-sm reject-btn"
                                    data-id="{{ $app->id }}">
                                    Reject
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Loan Application Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="reviewContent">
                    <p>Loading...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="rejectionForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Loan Application</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label for="remarks" class="form-label">Rejection Reason <span
                                    class="text-danger">*</span></label>
                            <textarea name="remarks" id="remarks" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


<script src="{{ asset('admin/assets/js/jquery-3.6.0.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Review button
        $('.review-btn').click(function() {
            let appId = $(this).data('id');
            $('#reviewContent').html('<p>Loading...</p>');
            $('#reviewModal').modal('show');

            $.get("{{ url('loan-applications') }}/" + appId + "/review", function(data) {
                let html = `
        <div class="row">
            <div class="col-md-6 mb-2">
                <p><strong>Name:</strong> ${data.user.name}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Email:</strong> ${data.user.email}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Phone:</strong> ${data.user.phone ?? '-'}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Loan Setting:</strong> ${data.loanSetting.loan_name}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Purpose:</strong> ${data.purpose?.name ?? data.application.other_purpose}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Amount:</strong> ₹${parseFloat(data.application.loan_amount).toFixed(2)}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Duration:</strong> ${data.application.loan_duration_months} months</p>
            </div>
            <div class="col-md-6 mb-2">
    <p><strong>Repayment Start:</strong> ${formatDate(data.repayment_start_date)}</p>
</div>
<div class="col-md-6 mb-2">
    <p><strong>Repayment End:</strong> ${formatDate(data.repayment_end_date)}</p>
</div>

            <div class="col-md-6 mb-2">
                <p><strong>Monthly Repayment:</strong> ₹${parseFloat(data.repayment_amount_per_month).toFixed(2)}</p>
            </div>
            <div class="col-md-6 mb-2">
                <p><strong>Approval Date:</strong> ${data.approval_date}</p>
            </div>
        </div>
        <hr>
        <h5>Repayment Schedule</h5>
    `;



                if (data.schedule.length > 0) {
                    html += `<table class="table table-bordered">
                    <thead><tr><th>Month</th><th>Due Date</th><th>Amount</th></tr></thead>
                    <tbody>`;
                    data.schedule.forEach(row => {
                        html += `<tr>
                        <td>${row.month}</td>
                        <td>${row.due_date}</td>
                        <td>₹${parseFloat(row.amount).toFixed(2)}</td>
                     </tr>`;
                    });
                    html += `</tbody></table>`;
                } else {
                    html += `<p>No repayment schedule defined.</p>`;
                }

                html += `
                <form action="/loan-applications/${data.application.id}/approve-final" method="POST" class="d-inline">
                    @csrf
                    <div class="mb-2">
                        <label for="notes" class="form-label">Approval Note</label>
                        <textarea name="notes" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Final Approve</button>
                </form>
                <button type="button" class="btn btn-danger reject-btn ms-2" data-id="${data.application.id}">
                    Reject
                </button>
            `;

                $('#reviewContent').html(html);
            });
        });

        // Reject button
        $(document).on('click', '.reject-btn', function() {
            let appId = $(this).data('id');
            $('#rejectionForm').attr('action', '/loan-applications/' + appId + '/reject');
            $('#remarks').val('');
            $('#rejectionModal').modal('show');
        });

        function formatDate(dateString) {
            if (!dateString) return '-';
            const options = {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            };
            return new Date(dateString).toLocaleDateString('en-GB', options);
        }
    });

    $(document).on('click', '.review-btn', function() {
        let appId = $(this).data('id');

        $.get(`/loan-applications/${appId}/check-limit`, function(response) {
            if (response.success) {
                $('#reviewContent').html('<p>Loading...</p>');
                $.get(`/loan-applications/${appId}/review`, function(data) {
                    let html = `
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <p><strong>Name:</strong> ${data.user.name}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Email:</strong> ${data.user.email}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Phone:</strong> ${data.user.phone ?? '-'}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Loan Setting:</strong> ${data.loanSetting.loan_name}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Purpose:</strong> ${data.purpose?.name ?? data.application.other_purpose}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Amount:</strong> ₹${parseFloat(data.application.loan_amount).toFixed(2)}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Duration:</strong> ${data.application.loan_duration_months} months</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Repayment Start:</strong> ${formatDate(data.repayment_start_date)}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Repayment End:</strong> ${formatDate(data.repayment_end_date)}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Monthly Repayment:</strong> ₹${parseFloat(data.repayment_amount_per_month).toFixed(2)}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p><strong>Approval Date:</strong> ${data.approval_date}</p>
                        </div>
                    </div>
                    <hr>
                    <h5>Repayment Schedule</h5>
                `;

                    if (data.schedule.length > 0) {
                        html += `<table class="table table-bordered">
                        <thead><tr><th>Month</th><th>Due Date</th><th>Amount</th></tr></thead>
                        <tbody>`;
                        data.schedule.forEach(row => {
                            html += `<tr>
                            <td>${row.month}</td>
                            <td>${row.due_date}</td>
                            <td>₹${parseFloat(row.amount).toFixed(2)}</td>
                         </tr>`;
                        });
                        html += `</tbody></table>`;
                    } else {
                        html += `<p>No repayment schedule defined.</p>`;
                    }

                    html += `
                    <form action="/loan-applications/${data.application.id}/approve-final" method="POST" class="d-inline">
                        @csrf
                        <div class="mb-2">
                            <label for="notes" class="form-label">Approval Note</label>
                            <textarea name="notes" class="form-control" rows="2" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Final Approve</button>
                    </form>
                    <button type="button" class="btn btn-danger reject-btn ms-2" data-id="${data.application.id}">
                        Reject
                    </button>
                `;

                    $('#reviewContent').html(html);
                    $('#reviewModal').modal('show');
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Limit Reached',
                    text: response.message,
                });
            }
        });
    });
</script>
