@extends('admin.layouts.layout')

@section('title', 'Contribution plans')
@section('admin')
@section('pagetitle', 'Contribution plans')

<div class="card">
    <div class="card-header">
        <h4>Add Contribution Plan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.contribution-plans.store') }}" method="POST">
            @csrf

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Plan Name <span class="text-danger">*</span></label>
                        <input type="text" name="plan_name" class="form-control"
                            value="{{ old('plan_name', $plan->plan_name ?? '') }}">
                        @error('plan_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label>Duration(Number)</label>
                        <input type="number" name="duration_months" class="form-control" placeholder="Add Number"
                            value="{{ old('duration_months', $plan->duration_months ?? '') }}">
                        @error('duration_months')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- Right Column -->
                <div class="col-md-6">

                    <div class="form-group mb-3">
                        <label>Monthly Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="monthly_amount" class="form-control"
                            value="{{ old('monthly_amount', $plan->monthly_amount ?? '') }}">
                        @error('monthly_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Duration Unit <span class="text-danger">*</span></label>
                        <select name="duration_unit" class="form-control">
                            <option value="month"
                                {{ old('duration_unit', $plan->duration_unit ?? '') == 'month' ? 'selected' : '' }}>
                                Month</option>
                            <option value="year"
                                {{ old('duration_unit', $plan->duration_unit ?? '') == 'year' ? 'selected' : '' }}>Year
                            </option>
                            <option value="thereafter"
                                {{ old('duration_unit', $plan->duration_unit ?? '') == 'thereafter' ? 'selected' : '' }}>
                                Thereafter
                            </option>

                        </select>
                        @error('duration_unit')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                </div>

                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Due Day of Month <span class="text-danger">*</span></label>
                        <input type="number" name="due_day" class="form-control" min="1" max="28"
                            value="{{ old('due_day', $plan->due_day ?? '') }}">
                        @error('due_day')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Penalty per Day <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="penalty_per_day" class="form-control"
                            value="{{ old('penalty_per_day', $plan->penalty_per_day ?? '') }}">
                        @error('penalty_per_day')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Grace Period (days) <span class="text-danger">*</span></label>
                        <input type="number" name="grace_period" class="form-control"
                            value="{{ old('grace_period', $plan->grace_period ?? '') }}">
                        @error('grace_period')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="form-group mb-3">
                        <label>Status</label> <span class="text-danger">*</span>
                        <select name="status" class="form-control">
                            <option value="active"
                                {{ old('status', $plan->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive"
                                {{ old('status', $plan->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div> <!-- end row -->

            <div class="mt-3 text-center">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('admin.contribution-plans.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>
@endsection
