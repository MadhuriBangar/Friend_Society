<!-- superadmin sidebar -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->


        {{-- master settings --}}
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-gear"></i><span>Master Settings</span><i class="bi bi-chevron-down ms-auto"> </i>
            </a>
            <ul id="settings-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li><a href="{{ route('create.generalSetting') }}"><i class="bi bi-circle"></i><span>General
                            Settings</span></a></li>
                <li><a href="#"><i class="bi bi-circle"></i><span>Society Terms and Condtions</span></a></li>

            </ul>
        </li>

        <!-- Settings -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"> </i>
            </a>
            <ul id="settings-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                <li><a href="{{ route('users.list') }}"><i class="bi bi-circle"></i><span>User Management</span></a>
                </li>
                <li><a href="{{ route('role.list') }}"><i class="bi bi-circle"></i><span>Role Management</span></a></li>
                <li><a href="{{ route('permission.list') }}"><i class="bi bi-circle"></i><span>Permission
                            Management</span></a></li>
            </ul>
        </li><!-- End Settings Nav -->

        <!-- Contribution Management -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#contribution-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-wallet"></i><span> Membership Contribution Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="contribution-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="{{ route('admin.contribution-plans.index') }}"><i class="bi bi-circle"></i><span>
                            Contribution plans settings</span></a></li>
                <li><a href="{{ route('admin.contributions.index') }}"><i class="bi bi-circle"></i><span>Add
                            Contributions</span></a></li>

                {{-- <li><a href="#"><i class="bi bi-circle"></i><span>user contribution History</span></a>
                </li> --}}

            </ul>
        </li><!-- End Contribution Management Nav -->

        <!-- Loan Management -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#loan-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-credit-card"></i><span>Loan Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="loan-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="{{ route('loan-settings.index') }}"><i class="bi bi-circle"></i><span>Loan
                            settings</span></a></li>
                <li><a href="{{ route('loan-purposes.index') }}"><i class="bi bi-circle"></i><span>Loan pupose
                            settings</span></a></li>
                <li><a href="{{ route('loan-application.index') }}"><i class="bi bi-circle"></i><span>Create Loan
                            Application</span></a></li>

                <li>
                    <a href="{{ route('loan-application.approvals.index') }}">
                        <i class="bi bi-circle"></i><span>Approve/Reject Loans</span>
                    </a>
                </li>

                <li><a href="#"><i class="bi bi-circle"></i><span>Loan Repayment Status</span></a></li>
            </ul>
        </li><!-- End Loan Management Nav -->

        <!-- Financial Transparency -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#transparency-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i><span>Financial Transparency</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="transparency-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="{{ route('admin.contributions.monthly-statement') }}"><i
                            class="bi bi-circle"></i><span>View Monthly Contribution</span></a></li>
                <li>
                    <a href="{{ route('loan.monthly') }}">
                        <i class="bi bi-circle"></i>
                        <span>View Monthly Loan</span>
                    </a>
                </li>

                <li><a href="#"><i class="bi bi-circle"></i><span>Audit Logs</span></a></li>
            </ul>
        </li><!-- End Financial Transparency Nav -->

        {{-- faq --}}
        {{-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#transparency-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-question-circle"></i><span>FAQ</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="transparency-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="#"><i class="bi bi-question-circle"></i><span>FAQ</span></a></li>
            </ul>
        </li> --}}


        {{-- cms page --}}
        {{-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#transparency-nav" data-bs-toggle="collapse" href="#">
                <i class="bi-file-text"></i><span>CMS Page </span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="transparency-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="#"><i class="bi-file-earmark-text"></i><span>Terms and conditions</span></a></li>
                <li><a href="#"><i class="bi-file-check"></i><span>privacy policy</span></a></li>
            </ul>
        </li> --}}
    </ul>
</aside><!-- End Sidebar-->
<!-- End Sidebar-->
