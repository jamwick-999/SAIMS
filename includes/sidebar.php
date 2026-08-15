<?php

$currentDirectory = basename(
    dirname($_SERVER['SCRIPT_FILENAME'])
);

?>

<aside class="saims-sidebar">

    <!-- =========================================
         SIDEBAR BRAND
    ========================================== -->

    <div class="saims-sidebar-brand">

        <div class="saims-brand-logo">
            <img
                src="/saims/assets/img/tesda-logo.png?v=9999"
                alt="TESDA Logo">
        </div>

        <div class="saims-brand-info">

            <div class="saims-brand-tesda">
                TESDA
            </div>

            <div class="saims-brand-line"></div>

            <div class="saims-brand-description">
                Scholarship Allocation and<br>
                Implementation Monitoring System
            </div>

        </div>

    </div>


    <!-- =========================================
         SIDEBAR NAVIGATION
    ========================================== -->

    <nav class="saims-sidebar-nav">

        <!-- DASHBOARD -->

        <a
            href="../dashboard/index.php"
            class="saims-nav-item <?= $currentDirectory === 'dashboard' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-speedometer2"></i>
            </span>

            <span class="saims-nav-text">
                Dashboard
            </span>

        </a>


        <!-- SCHOLARS -->

        <a
            href="../scholars/index.php"
            class="saims-nav-item <?= $currentDirectory === 'scholars' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-people-fill"></i>
            </span>

            <span class="saims-nav-text">
                Scholars
            </span>

        </a>


        <!-- TRAINING PROGRAMS -->

        <a
            href="../programs/index.php"
            class="saims-nav-item <?= $currentDirectory === 'programs' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-book-fill"></i>
            </span>

            <span class="saims-nav-text">
                Training Programs
            </span>

        </a>


        <!-- SCHOLARSHIP ALLOCATION -->

        <a
            href="../allocations/index.php"
            class="saims-nav-item <?= $currentDirectory === 'allocations' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            <span class="saims-nav-text">
                Scholarship Allocation
            </span>

        </a>


        <!-- USERS -->

        <a
            href="../users/index.php"
            class="saims-nav-item <?= $currentDirectory === 'users' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-person-badge-fill"></i>
            </span>

            <span class="saims-nav-text">
                Users
            </span>

        </a>


        <!-- REPORTS -->

        <a
            href="../reports/index.php"
            class="saims-nav-item <?= $currentDirectory === 'reports' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-bar-chart-fill"></i>
            </span>

            <span class="saims-nav-text">
                Reports
            </span>

        </a>


        <!-- ACTIVITY LOGS -->

        <a
            href="../activity_logs/index.php"
            class="saims-nav-item <?= $currentDirectory === 'activity_logs' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-clock-history"></i>
            </span>

            <span class="saims-nav-text">
                Activity Logs
            </span>

        </a>


        <!-- SETTINGS -->

        <a
            href="../setting/index.php"
            class="saims-nav-item <?= $currentDirectory === 'setting' ? 'active' : '' ?>">

            <span class="saims-nav-icon">
                <i class="bi bi-gear-fill"></i>
            </span>

            <span class="saims-nav-text">
                Settings
            </span>

        </a>

    </nav>

</aside>