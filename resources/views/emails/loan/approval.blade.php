<x-mail::message>
    # Congratulations {{ $user->name }}!

    We are pleased to inform you that your loan application (Reference Number: {{ $application->id }}) has been
    approved.

    ## Loan Details
    - **Loan Type:** {{ $application->loanSetting->loan_name ?? 'N/A' }}
    - **Purpose/Reason:** {{ $application->purpose->name ?? 'Not specified' }}
    - **Approved Loan Amount:** ₹{{ number_format($application->loan_amount, 2) }}
    - **Repayment Start Date:** {{ $application->repayment_start_date->format('d M Y') }}
    - **Repayment End Date:** {{ $application->repayment_end_date->format('d M Y') }}
    - **Monthly Repayment:** ₹{{ number_format($application->repayment_amount_per_month, 2) }}
    - **Approval Date:** {{ $application->approval_date->format('d M Y') }}
    - **Approval Note:** {{ $notes ?? 'N/A' }}

    ## Next Steps
    Please contact us if you have any questions or need assistance. Reach out to [Friend Society
    Support](mailto:support@friendsociety.com) or call us at +1-800-555-0123.

    ## Important Information
    - Repayments will begin on {{ $application->repayment_start_date->format('d M Y') }} and are due on the same day of
    each month.
    - Early repayment is allowed without penalty.
    - Please review the attached Truth in Lending Disclosure for full terms and conditions.

    <x-mail::button :url="route('member.loan.index')" color="blue">
        View Your Loan Details
    </x-mail::button>
    {{ config('app.name') }}
    [Friend Society Support](mailto:support@friendsociety.com) | +1-800-555-0123
    [www.friendsociety.com](https://www.friendsociety.com)

</x-mail::message>
