@extends('admin.layouts.layout')

@section('title', 'Contribution')
@section('admin')
@section('pagetitle', 'Contribution')

<div class="card">
    <div class="card-header">
        <h4>Add Contribution</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.contributions.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    {{-- Member --}}
                    <div class="form-group mb-3">
                        <label for="user_id">Member</label> <span class="text-danger">*</span>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="">-- Select Member --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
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
                                    data-grace="{{ $plan->grace_period }}" data-duration="{{ $plan->duration_months }}"
                                    data-unit="{{ $plan->duration_unit }}">
                                    {{ $plan->plan_name }} - ₹{{ $plan->monthly_amount }}/{{ $plan->duration_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Plan details (auto-filled display) --}}
                    {{-- <div id="plan-details" class="alert alert-info d-none">
                        <strong>Plan Details:</strong><br>
                        Amount: <span id="plan-amount"></span><br>
                        Duration: <span id="plan-duration"></span><br>
                        Due Day: <span id="plan-due-day"></span><br>
                        Penalty Per Day: <span id="plan-penalty"></span>
                    </div> --}}

                    {{-- Amount --}}
                    <div class="form-group mb-3">
                        <label>Amount</label> <span class="text-danger">*</span>
                        <input type="number" step="0.01" name="amount" class="form-control" required readonly>
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Month --}}
                    <div class="form-group mb-3">
                        <label>Month</label> <span class="text-danger">*</span>
                        <select name="month" id="month" class="form-control" required>
                            <option value="">-- Select Month --</option>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>



                    {{-- Status --}}
                    <div class="form-group mb-3">
                        <label>Status</label> <span class="text-danger">*</span>
                        <select name="status" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="late">Late</option>
                        </select>
                    </div>

                </div>

                <div class="col-md-6">
                    {{-- Due Date --}}
                    <div class="form-group mb-3">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control" required readonly>
                    </div>

                    {{-- Paid Date --}}
                    <div class="form-group mb-3">
                        <label>Paid Date</label>
                        <input type="date" name="paid_date" class="form-control" value="{{ date('Y-m-d') }}"
                            readonly>
                    </div>


                    {{-- Penalty --}}
                    <div class="form-group mb-3">
                        <label>Penalty Amount</label>
                        <input type="number" step="0.01" name="penalty_amount" class="form-control" value="0"
                            readonly>
                    </div>


                    {{-- Year --}}
                    <div class="form-group mb-3">
                        <label>Year</label> <span class="text-danger">*</span>
                        <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
                    </div>

                </div>
            </div>

            {{-- Buttons --}}
            <button type="submit" class="btn btn-success">Save</button>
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

        function updatePlanDetails() {
            const $opt = $('#plan_id').find(':selected');
            if (!$opt.val()) {
                $("input[name='amount']").val('');
                $("input[name='penalty_amount']").val(0);
                $("input[name='due_date']").val('');
                return;
            }

            const amount = $opt.data('amount');
            const dueDay = parseInt($opt.data('dueDay'), 10);
            const penaltyPerDay = parseInt($opt.data('penalty'), 10) || 0;
            const gracePeriod = parseInt($opt.data('grace'), 10) || 0;

            $("input[name='amount']").val(amount);

            const monthVal = parseInt($('#month').val(), 10);
            const yearVal = parseInt($("input[name='year']").val(), 10);

            if (monthVal && yearVal && dueDay) {
                const monthIndex = monthVal - 1;
                const maxDay = daysInMonth(yearVal, monthIndex);
                const safeDay = Math.min(dueDay, maxDay);
                const dueDate = new Date(yearVal, monthIndex, safeDay);

                $("input[name='due_date']").val(dueDate.toISOString().split('T')[0]);

                // check paid_date
                const paidDateStr = $("input[name='paid_date']").val();
                if (paidDateStr) {
                    const paidDate = new Date(paidDateStr);
                    const graceDate = new Date(dueDate);
                    graceDate.setDate(graceDate.getDate() + gracePeriod);

                    let penalty = 0;
                    if (paidDate > graceDate) {
                        const diffDays = Math.ceil((paidDate - graceDate) / (1000 * 60 * 60 * 24));
                        penalty = diffDays * penaltyPerDay;
                    }
                    $("input[name='penalty_amount']").val(penalty);
                } else {
                    $("input[name='penalty_amount']").val(0);
                }
            }
        }

        // Bind events
        $('#plan_id, #month, input[name="year"], input[name="paid_date"]').on('change', updatePlanDetails);

        updatePlanDetails(); // init
    });
</script>
