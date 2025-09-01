@extends('members::layouts.master')

@section('title', 'Add Contribution')
@section('pagetitle', 'Add Contribution')
@section('member')

    <div class="card">
        <div class="card-header">
            <h4>Add Contribution</h4>
            <a href="{{ route('member.contributions.index') }}" class="btn btn-secondary float-end">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body">


            <form action="{{ route('member.contributions.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="month" class="form-label">Month <span class="text-danger">*</span></label>
                        <select name="month" id="month" class="form-select">
                            <option value="">--Select Month--</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                        @error('month')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" id="year" class="form-control"
                            value="{{ old('year', date('Y')) }}" required>
                    </div>
                    @error('year')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="amount" class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="amount" class="form-control"
                            value="{{ old('amount', $plan->monthly_amount) }}" step="0.01" readonly>
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>




                    <div class="mb-3 col-md-6">
                        <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" id="due_date" class="form-control"
                            value="{{ old('due_date') }}">
                        @error('due_date"')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>



                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="paid_date" class="form-label">Paid Date <span class="text-danger">*</span></label>
                        <input type="date" name="paid_date" id="paid_date" class="form-control"
                            value="{{ old('paid_date', date('Y-m-d')) }}">
                        @error('paid_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label for="penalty_amount" class="form-label">Penalty Amount (₹) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="penalty_amount" id="penalty_amount" class="form-control"
                            value="{{ old('penalty_amount', 0) }}" step="0.01" readonly>

                        @error('penalty_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                {{-- <div class="mb-3 col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">Select Status</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late</option>
                    </select>
                </div> --}}

                {{-- Hidden plan data for JS --}}
                <select id="plan_id" style="display:none">
                    <option value="{{ $plan->id }}" data-amount="{{ $plan->monthly_amount }}"
                        data-due-day="{{ $plan->due_day }}" data-grace="{{ $plan->grace_period }}"
                        data-penalty="{{ $plan->penalty_per_day }}" selected>
                        {{ $plan->plan_name }}
                    </option>
                </select>


                <button type="submit" class="btn btn-success text-center">
                    <i class="bi bi-check-circle"></i> Save Contribution
                </button>
            </form>
        </div>
    </div>

@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        function daysInMonth(year, monthIndex) {
            return new Date(year, monthIndex + 1, 0).getDate();
        }

        function updatePlanDetails() {
            const $opt = $('#plan_id').find(':selected');
            if (!$opt.val()) return;

            const amount = $opt.data('amount');
            const dueDay = parseInt($opt.data('due-day'), 10);
            const penaltyPerDay = parseInt($opt.data('penalty'), 10) || 0;
            const gracePeriod = parseInt($opt.data('grace'), 10) || 0;

            $('#amount').val(amount);

            const monthVal = parseInt($('#month').val(), 10);
            const yearVal = parseInt($('#year').val(), 10);

            if (monthVal && yearVal && dueDay) {
                const monthIndex = monthVal - 1;
                const maxDay = daysInMonth(yearVal, monthIndex);
                const safeDay = Math.min(dueDay, maxDay);
                const dueDate = new Date(yearVal, monthIndex, safeDay);

                $('#due_date').val(dueDate.toISOString().split('T')[0]);

                // Calculate penalty
                const paidDateStr = $('#paid_date').val();
                let penalty = 0;
                if (paidDateStr) {
                    const paidDate = new Date(paidDateStr);
                    const graceDate = new Date(dueDate);
                    graceDate.setDate(graceDate.getDate() + gracePeriod);

                    if (paidDate > graceDate) {
                        const diffDays = Math.floor((paidDate - graceDate) / (1000 * 60 * 60 * 24));
                        penalty = diffDays * penaltyPerDay;
                    }
                }
                $('#penalty_amount').val(penalty);
            }
        }

        // Bind events
        $('#month, #year, #paid_date').on('change', updatePlanDetails);

        updatePlanDetails(); // initialize
    });
</script>
