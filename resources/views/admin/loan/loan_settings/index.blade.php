@extends('admin.layouts.layout')

@section('title', 'Loan Settings')
@section('pagetitle', 'Loan Settings')

@section('admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Loan Settings</h4>
            <a href="{{ route('loan-settings.create') }}" class="btn btn-primary btn-sm">Add New</a>
        </div>
        <div class="card-body">
            {{-- @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif --}}

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>

                        <th>ID</th>
                        <th>Loan Name</th>
                        <th>Min Loan Amount (₹)</th>
                        <th>Max Loan Amount (₹)</th>
                        <th>Max Active Loan user/month</th>
                        <th>Reapplication Gap</th>
                        <th>Repayment Duration</th>
                        <th>Grace Period (Days)</th>
                        <th>Penalty per Day (₹)</th>

                        <th>Status</th>
                        <th class="text-nowrap" style="width: 120px;">Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($settings as $index => $setting)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $setting->loan_name }}</td>
                            <td>{{ $setting->min_loan_amount }}</td>
                            <td>{{ $setting->max_loan_amount }}</td>
                            <td>{{ $setting->max_active_loans }}</td>
                            <td>{{ $setting->reapplication_gap_days }} days</td>
                            <td>{{ $setting->repayment_duration_months }} months</td>
                            <td>{{ $setting->grace_period_days }}</td>
                            <td>{{ $setting->penalty_per_day }}</td>

                            <td>
                                @if ($setting->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{-- edit --}}
                                <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $setting->id }}"
                                    data-loan_name="{{ $setting->loan_name }}" data-min="{{ $setting->min_loan_amount }}"
                                    data-max="{{ $setting->max_loan_amount }}"
                                    data-active="{{ $setting->max_active_loans }}"
                                    data-gap_value="{{ $setting->reapplication_gap_days }}"
                                    data-gap_unit="{{ $setting->reapplication_gap_unit }}"
                                    data-duration_value="{{ $setting->repayment_duration_months }}"
                                    data-duration_unit="{{ $setting->repayment_duration_unit }}"
                                    data-grace_period="{{ $setting->grace_period_days }}"
                                    data-penalty="{{ $setting->penalty_per_day }}" data-status="{{ $setting->status }}"><i
                                        class="bi bi-pencil-square"></i>

                                </button>

                                <form action="{{ route('loan-settings.destroy', $setting->id) }}" method="POST"
                                    class="delete-form" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No loan settings found.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" id="editForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Loan Setting</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Loan Name <span class="text-danger">*</span></label>
                                    <input type="text" name="loan_name" id="edit_loan_name" class="form-control"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Min Loan Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="min_loan_amount" id="edit_min_loan" class="form-control"
                                        required>
                                </div>


                                <div class="mb-3">
                                    <label>Max Loan Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="max_loan_amount" id="edit_max_loan" class="form-control"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Max Active Loans <span class="text-danger">*</span></label>
                                    <input type="number" name="max_active_loans" id="edit_max_active" class="form-control"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Reapplication Gap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="reapplication_gap_value" id="edit_gap_value"
                                            class="form-control" required>
                                        <select name="reapplication_gap_unit" id="edit_gap_unit" class="form-select">
                                            <option value="days">Days</option>
                                            <option value="months">Months</option>
                                            <option value="years">Years</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Repayment Duration <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="repayment_duration_value" id="edit_duration_value"
                                            class="form-control" required>
                                        <select name="repayment_duration_unit" id="edit_duration_unit" class="form-select">
                                            <option value="days">Days</option>
                                            <option value="months">Months</option>
                                            <option value="years">Years</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Grace Period (Days) <span class="text-danger">*</span></label>
                                    <input type="number" name="grace_period_days" id="edit_grace_period"
                                        class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Penalty per Day (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="penalty_per_day" id="edit_penalty_per_day"
                                        class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="edit_status" class="form-select">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button type="submit" class="btn btn-success me-2">Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- JS to populate modal -->
            <script>
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.dataset.id;
                        const editForm = document.getElementById('editForm');
                        editForm.action = `/loan-settings/${id}`;
                        document.getElementById('edit_loan_name').value = this.dataset.loan_name;
                        document.getElementById('edit_min_loan').value = this.dataset.min;
                        document.getElementById('edit_max_loan').value = this.dataset.max;
                        document.getElementById('edit_max_active').value = this.dataset.active;
                        document.getElementById('edit_gap_value').value = this.dataset.gap_value;
                        document.getElementById('edit_gap_unit').value = this.dataset.gap_unit;
                        document.getElementById('edit_duration_value').value = this.dataset.duration_value;
                        document.getElementById('edit_duration_unit').value = this.dataset.duration_unit;
                        document.getElementById('edit_grace_period').value = this.dataset.grace_period;
                        document.getElementById('edit_penalty_per_day').value = this.dataset.penalty;

                        document.getElementById('edit_status').value = this.dataset.status;

                        new bootstrap.Modal(document.getElementById('editModal')).show();
                    });
                });

                document.addEventListener('DOMContentLoaded', function() {
                    // Select all delete forms
                    document.querySelectorAll('.delete-form').forEach(function(form) {
                        form.addEventListener('submit', function(e) {
                            e.preventDefault(); // prevent normal form submission

                            Swal.fire({
                                title: 'Are you sure?',
                                text: "You won't be able to revert this!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#3085d6',
                                confirmButtonText: 'Yes, delete it!'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    form.submit(); // submit the form if confirmed
                                }
                            });
                        });
                    });
                });
            </script>


        </div>
    </div>
@endsection
