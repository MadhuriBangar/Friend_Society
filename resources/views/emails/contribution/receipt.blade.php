<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Contribution Receipt</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding:20px;">

    <!-- Centered container -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="20" cellspacing="0" border="0"
                    style="background:#ffffff; border:1px solid #ddd; border-radius:8px;">

                    <tr>
                        <td>
                            <h2 style="text-align:center; color:#333;">Contribution Receipt</h2>
                            <p>Hello {{ $contribution->user->name }},</p>
                            <p>Thank you for your contribution. Here are your receipt details:</p>

                            <table width="100%" cellpadding="8" cellspacing="0" border="1"
                                style="border-collapse: collapse; text-align:left;">
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Plan</th>
                                    <td>{{ $contribution->plan->plan_name }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Month/Year</th>
                                    <td>{{ \Carbon\Carbon::createFromDate($contribution->year, (int) $contribution->month, 1)->format('F Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Amount Paid</th>
                                    <td>₹{{ number_format($contribution->amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Penalty</th>
                                    <td>₹{{ number_format($contribution->penalty_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Total Amount</th>
                                    <td>
                                        ₹{{ number_format($contribution->amount + $contribution->penalty_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Due Date</th>
                                    <td>{{ \Carbon\Carbon::parse($contribution->due_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f1f1f1;">Paid Date</th>
                                    <td>{{ $contribution->paid_date ? \Carbon\Carbon::parse($contribution->paid_date)->format('d M Y') : 'Not Paid Yet' }}
                                    </td>
                                </tr>

                            </table>

                            <p style="text-align:center; margin:20px 0;">
                                <a href="{{ route('member.contributions.index') }}"
                                    style="display:inline-block; padding:10px 20px; background:#3490dc; color:#fff; text-decoration:none; border-radius:5px;">
                                    View Contributions
                                </a>
                            </p>

                            <p>Thanks,<br>{{ config('app.name') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>
