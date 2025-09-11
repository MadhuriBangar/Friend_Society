@extends('admin.layouts.layout')
@section('title', 'Loan Purposes')
@section('pagetitle', 'Loan Purposes')

@section('admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Loan Purposes</h4>
            <a href="{{ route('loan-purposes.create') }}" class="btn btn-primary btn-sm">+ Add Purpose</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purposes as $purpose)
                        <tr>
                            <td>{{ $purpose->id }}</td>
                            <td>{{ $purpose->name }}</td>
                            <td>
                                <span class="badge bg-{{ $purpose->is_active ? 'success' : 'secondary' }}">
                                    {{ $purpose->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <!-- Edit Button -->
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPurposeModal{{ $purpose->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <!-- Delete Button -->
                                <button type="button" class="btn btn-danger btn-sm delete-btn"
                                    data-id="{{ $purpose->id }}">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>

                                <!-- Hidden Delete Form -->
                                <form id="delete-form-{{ $purpose->id }}"
                                    action="{{ route('loan-purposes.destroy', $purpose->id) }}" method="POST"
                                    style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editPurposeModal{{ $purpose->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('loan-purposes.update', $purpose->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Loan Purpose</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Purpose Name</label>
                                                <input type="text" name="name" value="{{ $purpose->name }}"
                                                    class="form-control" required>
                                            </div>
                                            <div class="form-check mb-3">
                                                <input type="checkbox" name="is_active" id="is_active{{ $purpose->id }}"
                                                    class="form-check-input" {{ $purpose->is_active ? 'checked' : '' }}>
                                                <label for="is_active{{ $purpose->id }}"
                                                    class="form-check-label">Active</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No loan purposes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                let purposeId = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This purpose will be deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + purposeId).submit();
                    }
                });
            });
        });
    });
</script>
