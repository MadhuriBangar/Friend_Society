@extends('admin.layouts.layout')

@section('title', 'Contribution')
@section('admin')
@section('pagetitle', 'Contribution')

<div class="card">
    <div class="card-header">
        <h4>Edit Contribution</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.contributions.update', $contribution->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    {{-- Member --}}
                    <div class="form-group mb-3">
                        <label for="user_id">Member</label> <span class="text-danger">*</span>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="">-- Select Member --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ $contribution->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Plan --}}
                    <div class="form-group mb-3">
                        <label for="plan_id">Contribution Plan</label> <span class="text-danger">*</span>
                        <select name="plan_id" id="plan_id" class="form-control" required>
                            <option value="">-- Select Plan --</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" data-amount="{{ $plan->monthly_amount }}"
                                    data-due-day="{{ $plan->due_day }}" data-penalty="{{ $plan->penalty_per_day }}"
                                    data-duration="{{ $plan->duration_months }}" data-unit="{{ $plan->duration_unit }}"
                                    {{ $contribution->plan_id == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->plan_name }} - ₹{{ $plan->monthly_amount }}/{{ $plan->duration_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Amount --}}
                    <div class="form-group mb-3">
                        <label>Amount</label> <span class="text-danger">*</span>
                        <input type="number" step="0.01" name="amount" class="form-control"
                            value="{{ $contribution->amount }}" required readonly>
                    </div>

                    {{-- Month --}}
                    <div class="form-group mb-3">
                        <label>Month</label> <span class="text-danger">*</span>
                        <select name="month" id="month" class="form-control" required>
                            <option value="">-- Select Month --</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}"
                                    {{ $contribution->month == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-3">
                        <label>Status</label> <span class="text-danger">*</span>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $contribution->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="paid" {{ $contribution->status == 'paid' ? 'selected' : '' }}>Paid
                            </option>
                            <option value="late" {{ $contribution->status == 'late' ? 'selected' : '' }}>Late
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- Due Date --}}
                    <div class="form-group mb-3">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control"
                            value="{{ $contribution->due_date }}" required readonly>
                    </div>

                    {{-- Paid Date --}}
                    <div class="form-group mb-3">
                        <label>Paid Date</label>
                        <input type="date" name="paid_date" class="form-control"
                            value="{{ $contribution->paid_date }}">
                    </div>

                    {{-- Penalty --}}
                    <div class="form-group mb-3">
                        <label>Penalty Amount</label>
                        <input type="number" step="0.01" name="penalty_amount" class="form-control"
                            value="{{ $contribution->penalty_amount }}" readonly>
                    </div>

                    {{-- Year --}}
                    <div class="form-group mb-3">
                        <label>Year</label> <span class="text-danger">*</span>
                        <input type="number" name="year" class="form-control" value="{{ $contribution->year }}"
                            required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        function daysInMonth(year, monthIndex) {
            return new Date(year, monthIndex + 1, 0).getDate();
        }

        function formatDate(year, monthIndex, day) {
            const m = String(monthIndex + 1).padStart(2, '0');
            const d = String(day).padStart(2, '0');
            return `${year}-${m}-${d}`;
        }

        function updatePlanDetails() {
            const $opt = $('#plan_id').find(':selected');
            if (!$opt.val()) return;

            const amount = $opt.data('amount');
            const dueDay = parseInt($opt.data('due-day'), 10);
            $("input[name='amount']").val(amount);

            const monthVal = parseInt($('#month').val(), 10);
            const yearVal = parseInt($("input[name='year']").val(), 10);

            if (monthVal && yearVal && dueDay) {
                const monthIndex = monthVal - 1;
                const maxDay = daysInMonth(yearVal, monthIndex);
                const safeDay = Math.min(dueDay, maxDay);
                const dueDate = formatDate(yearVal, monthIndex, safeDay);
                $("input[name='due_date']").val(dueDate);
            }
        }

        $('#plan_id, #month, input[name="year"]').on('change', updatePlanDetails);
        updatePlanDetails(); // run once on load
    });
</script>
