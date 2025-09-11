<!DOCTYPE html>
<html>

<head>
    <title>Loan Approval - {{ $loan->user->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h2,
        h4 {
            margin: 0;
        }
    </style>
</head>

<body>
    <h2>Loan Application Review</h2>
    <h4>Borrower Information</h4>
    <p><strong>Name:</strong> {{ $loan->user->name }}</p>
    <p><strong>Email:</strong> {{ $loan->user->email }}</p>
    <p><strong>Phone:</strong> {{ $loan->user->phone }}</p>

    <h4>Loan Details</h4>
    <p><strong>Loan Setting:</strong> {{ $loan->loanSetting->loan_name }}</p>
    <p><strong>Purpose:</strong> {{ $loan->loanPurpose->name ?? $loan->other_purpose }}</p>
    <p><strong>Amount:</strong> ₹{{ number_format($loan->loan_amount, 2) }}</p>
    <p><strong>Duration:</strong> {{ $loan->loan_duration_months }} months</p>
    <p><strong>Repayment Start:</strong> {{ \Carbon\Carbon::parse($loan->repayment_start_date)->format('d M Y') }}</p>
    <p><strong>Repayment End:</strong> {{ \Carbon\Carbon::parse($loan->repayment_end_date)->format('d M Y') }}</p>
    <p><strong>Monthly Repayment:</strong> ₹{{ number_format($loan->repayment_amount_per_month, 2) }}</p>
    <p><strong>Approval Date:</strong> {{ \Carbon\Carbon::parse($loan->approval_date)->format('d M Y') }}</p>
    <p><strong>Approval Note:</strong> {{ $approvalNote }}</p>

    <h4>Repayment Schedule</h4>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Due Date</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($schedule as $row)
                <tr>
                    <td>{{ $row['month'] }}</td>
                    <td>{{ $row['due_date'] }}</td>
                    <td>₹{{ number_format($row['amount'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
