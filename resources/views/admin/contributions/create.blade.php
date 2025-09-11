@extends('admin.layouts.layout')

@section('title', 'Contribution')
@section('admin')
@section('pagetitle', 'Contribution')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Add Contribution</h4>
        <a href="{{ route('admin.contributions.index') }}" class="btn btn-info btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.contributions.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    {{-- Member --}}
                    <div class="form-group mb-3">
                        <label for="user_id">Member</label> <span class="text-danger">*</span>
                        <select name="user_id" id="user_id" class="form-control">
                            <option value="">-- Select Member --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Plan --}}
                    <div class="form-group mb-3">
                        <label for="plan_id">Contribution Plan</label> <span class="text-danger">*</span>
                        <select name="plan_id" id="plan_id" class="form-control">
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
                        @error('plan_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>



                    {{-- Amount --}}
                    <div class="form-group mb-3">
                        <label>Amount</label> <span class="text-danger">*</span>
                        <input type="number" step="0.01" name="amount" class="form-control"readonly>
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Month --}}
                    <div class="form-group mb-3">
                        <label>Month</label> <span class="text-danger">*</span>
                        <select name="month" id="month" class="form-control">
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
                        @error('month')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Year --}}
                    <div class="form-group mb-3">
                        <label>Year</label> <span class="text-danger">*</span>

                        <select name="year" class="form-control" required>
                            <option value="">-- Select Year --</option>
                            @php
                                $currentYear = date('Y');
                                $startYear = $currentYear - 5;
                                $endYear = $currentYear + 100;
                            @endphp

                            @for ($year = $startYear; $year <= $endYear; $year++)
                                <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                        @error('year')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>




                </div>

                <div class="col-md-6">
                    {{-- Due Date --}}
                    <div class="form-group mb-3">
                        <label>Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control" readonly>
                        @error('date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Paid Date --}}
                    <div class="form-group mb-3">
                        <label>Paid Date <span class="text-danger">*</span></label>
                        <input type="date" name="paid_date" class="form-control" value="{{ date('Y-m-d') }}"
                            readonly>
                        @error('paid_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Penalty --}}
                    <div class="form-group mb-3">
                        <label>Penalty Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="penalty_amount" class="form-control" value="0"
                            readonly>
                        @error('penalty_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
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
            </div>

            {{-- Buttons --}}
            <div class="form-group text-center mt-4">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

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
            const dueDay = parseInt($opt.data('due-day'), 10);

            const penaltyPerDay = parseInt($opt.data('penalty'), 10) || 0;
            const gracePeriod = parseInt($opt.data('grace'), 10) || 0;

            $("input[name='amount']").val(amount);

            const monthVal = parseInt($('#month').val(), 10);
            const yearVal = parseInt($("select[name='year']").val(), 10);


            if (monthVal && yearVal && dueDay) {
                const monthIndex = monthVal - 1;
                const maxDay = daysInMonth(yearVal, monthIndex);
                const safeDay = Math.min(dueDay, maxDay);
                const dueDate = new Date(yearVal, monthIndex, safeDay);

                const yyyy = dueDate.getFullYear();
                const mm = String(dueDate.getMonth() + 1).padStart(2, '0');
                const dd = String(dueDate.getDate()).padStart(2, '0');
                $("input[name='due_date']").val(`${yyyy}-${mm}-${dd}`);

                // check paid_date
                const paidDateStr = $("input[name='paid_date']").val();
                if (paidDateStr) {
                    const paidDate = new Date(paidDateStr);
                    const graceDate = new Date(dueDate);
                    graceDate.setDate(graceDate.getDate() + gracePeriod);

                    let penalty = 0;
                    if (paidDate > graceDate) {
                        const diffDays = Math.floor((paidDate - graceDate) / (1000 * 60 * 60 * 24));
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

    function calculatePenalty(dueDate, paidDate, gracePeriod, penaltyPerDay) {
        let penalty = 0;

        if (paidDate && dueDate) {
            let graceDate = new Date(dueDate);
            graceDate.setDate(graceDate.getDate() + gracePeriod);

            if (paidDate > graceDate) {
                let diffTime = paidDate - graceDate;
                let diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                penalty = diffDays * penaltyPerDay;
            }
        }

        // Never negative
        penalty = Math.max(0, penalty);

        $("input[name='penalty_amount']").val(penalty.toFixed(2));
    }

    document.addEventListener('DOMContentLoaded', function() {
        let userSelect = document.getElementById('user_id');
        let planSelect = document.getElementById('plan_id');

        userSelect.addEventListener('change', function() {
            let userId = this.value;

            planSelect.innerHTML = '<option value="">Loading...</option>';

            if (userId) {
                fetch("{{ url('admin/contributions/eligible-plans') }}/" + userId)
                    .then(response => response.json())
                    .then(data => {
                        planSelect.innerHTML = '<option value="">-- Select Plan --</option>';
                        data.forEach(plan => {
                            planSelect.innerHTML += `
                <option value="${plan.id}"
                    data-amount="${plan.monthly_amount}"
                    data-due-day="${plan.due_day}"
                    data-penalty="${plan.penalty_per_day}"
                    data-grace="${plan.grace_period}"
                    data-duration="${plan.duration_months ?? ''}"
                    data-unit="${plan.duration_unit}">
                    ${plan.plan_name} - ₹${plan.monthly_amount}/${plan.duration_unit}
                </option>`;
                        });
                    })
                    .catch(err => {
                        planSelect.innerHTML = '<option value="">Error loading plans</option>';
                        console.error(err);
                    });

            } else {
                planSelect.innerHTML = '<option value="">-- Select Plan --</option>';
            }
        });
    });
</script>
