<!-- superadmin sidebar -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>My Dashboard</span>
            </a>
        </li>

        <!-- End Dashboard Nav -->





        <!-- Contribution Management -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#contribution-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-cash-stack"></i><span>Contribution Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="contribution-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('member.contributions.index') }}">
                        <i class="bi bi-cash-stack"></i>
                        <span>Make Contribution</span>
                    </a>
                </li>

                <li><a href="{{ route('member.contributions.history') }}"><i class="bi bi-journal-text"></i><span>My
                            Contribution History</span></a></li>
            </ul>
        </li>

        <!-- End Contribution Management Nav -->

        <!-- Loan Management -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#loan-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bank"></i><span>Loans</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="loan-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('member.loan.index') }}">
                        <i class="bi bi-bank"></i>
                        <span>Apply for Loan</span>
                    </a>
                </li>


                <li><a href="#"><i class="bi bi-cash-coin"></i><span>Loan Repayment</span></a></li>
            </ul>
        </li>
        <!-- End Loan Management Nav -->

        <!-- FReports & Statements -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#transparency-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-file-earmark-text"></i><span>Reports & Statements</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="transparency-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href="#"><i class="bi bi-file-earmark-text"></i><span>My Monthly Statement</span></a></li>
                <li><a href="#"><i class="bi bi-clipboard-data"></i><span>Society Fund Statement</span></a></li>
            </ul>
        </li>
        <!-- End Financial Transparency Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" ata-bs-target="#transparency-nav" data-bs-toggle="collapse" href="">
                <i class="bi bi-list-task"></i><span>General</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="transparency-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li><a href=""><i class="bi bi-megaphone"></i><span>Announcements / Notices</span></a></li>
                <li><a href=""><i class="bi bi-balance-scale"></i><span>Rules & Policies(terms and
                            conditions)</span></a></li>
            </ul>
        </li>

    </ul>
</aside><!-- End Sidebar-->
<!-- End Sidebar-->
