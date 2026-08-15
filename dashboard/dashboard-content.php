<?php
/*
|--------------------------------------------------------------------------
| DASHBOARD CONTENT
|--------------------------------------------------------------------------
| This file only displays the dashboard.
| Database/session logic should be handled by dashboard/index.php.
|--------------------------------------------------------------------------
*/
?>

<!-- =========================================================
     DASHBOARD HEADER
========================================================= -->

<div class="dashboard-page-header">

    <div>
        <span class="dashboard-eyebrow">
            TESDA SAIMS
        </span>

        <h2 class="dashboard-title">
            Dashboard
        </h2>

        <p class="dashboard-subtitle">
            Scholarship Allocation and Implementation Monitoring System
        </p>
    </div>

    <div class="dashboard-welcome">

        <span>
            Welcome back
        </span>

        <strong>
            <?= htmlspecialchars(
                $fullname ?? 'User',
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </strong>

    </div>

</div>


<!-- =========================================================
     STATISTICS
========================================================= -->

<div class="row g-4 dashboard-statistics">

    <!-- TOTAL SCHOLARS -->
    <div class="col-xl-3 col-md-6">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-info">

                <span class="dashboard-stat-label">
                    Total Scholars
                </span>

                <h3>
                    <?= number_format(
                        (int)($totalScholars ?? 0)
                    ) ?>
                </h3>

                <small>
                    Registered scholars
                </small>

            </div>

            <div class="dashboard-stat-icon primary">
                <i class="bi bi-people-fill"></i>
            </div>

        </div>

    </div>


    <!-- ACTIVE SCHOLARS -->
    <div class="col-xl-3 col-md-6">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-info">

                <span class="dashboard-stat-label">
                    Active Scholars
                </span>

                <h3>
                    <?= number_format(
                        (int)($activeScholars ?? 0)
                    ) ?>
                </h3>

                <small>
                    Currently active
                </small>

            </div>

            <div class="dashboard-stat-icon success">
                <i class="bi bi-person-check-fill"></i>
            </div>

        </div>

    </div>


    <!-- TRAINING PROGRAMS -->
    <div class="col-xl-3 col-md-6">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-info">

                <span class="dashboard-stat-label">
                    Training Programs
                </span>

                <h3>
                    <?= number_format(
                        (int)($totalPrograms ?? 0)
                    ) ?>
                </h3>

                <small>
                    Available programs
                </small>

            </div>

            <div class="dashboard-stat-icon warning">
                <i class="bi bi-book-fill"></i>
            </div>

        </div>

    </div>


    <!-- ALLOCATIONS -->
    <div class="col-xl-3 col-md-6">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-info">

                <span class="dashboard-stat-label">
                    Allocations
                </span>

                <h3>
                    <?= number_format(
                        (int)($totalAllocations ?? 0)
                    ) ?>
                </h3>

                <small>
                    Scholarship allocations
                </small>

            </div>

            <div class="dashboard-stat-icon danger">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     RECENT RECORDS
========================================================= -->

<div class="row g-4 dashboard-section">


    <!-- =====================================================
         RECENT SCHOLARS
    ====================================================== -->

    <div class="col-xl-6">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-heading">

                        <div class="dashboard-card-icon primary">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>

                            <h5>
                                Recent Scholars
                            </h5>

                            <p>
                                Recently registered scholars
                            </p>

                        </div>

                    </div>

                </div>


                <a
                    href="../scholars/index.php"
                    class="dashboard-view-button">

                    View All

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <div class="dashboard-table-container">

                <div class="table-responsive">

                    <table class="table dashboard-table">

                        <thead>

                            <tr>

                                <th>
                                    Scholar No.
                                </th>

                                <th>
                                    Scholar
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (
                                isset($recentScholars) &&
                                $recentScholars instanceof mysqli_result &&
                                $recentScholars->num_rows > 0
                            ): ?>

                                <?php while (
                                    $row =
                                    $recentScholars->fetch_assoc()
                                ): ?>

                                    <?php

                                    $scholarNo =
                                        $row['scholar_no']
                                        ?? 'N/A';

                                    $firstName =
                                        $row['firstname']
                                        ?? '';

                                    $lastName =
                                        $row['lastname']
                                        ?? '';

                                    $scholarName =
                                        trim(
                                            $lastName .
                                                ', ' .
                                                $firstName
                                        );

                                    $scholarStatus =
                                        $row['status']
                                        ?? 'Unknown';

                                    $statusClass = 'secondary';

                                    if (
                                        $scholarStatus === 'Active'
                                    ) {

                                        $statusClass =
                                            'success';
                                    } elseif (
                                        $scholarStatus === 'Completed'
                                    ) {

                                        $statusClass =
                                            'primary';
                                    } elseif (
                                        $scholarStatus === 'Dropped'
                                    ) {

                                        $statusClass =
                                            'danger';
                                    }

                                    ?>

                                    <tr>

                                        <td>

                                            <span class="scholar-number">

                                                <?= htmlspecialchars(
                                                    $scholarNo,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </span>

                                        </td>


                                        <td>

                                            <div class="dashboard-person">

                                                <div class="dashboard-avatar">

                                                    <?= strtoupper(
                                                        substr(
                                                            $firstName,
                                                            0,
                                                            1
                                                        )
                                                    ) ?>

                                                </div>

                                                <div>

                                                    <strong>

                                                        <?= htmlspecialchars(
                                                            $scholarName,
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>

                                                    </strong>

                                                    <small>
                                                        Scholar
                                                    </small>

                                                </div>

                                            </div>

                                        </td>


                                        <td>

                                            <span
                                                class="dashboard-status <?= $statusClass ?>">

                                                <span></span>

                                                <?= htmlspecialchars(
                                                    $scholarStatus,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="3"
                                        class="dashboard-empty">

                                        <i class="bi bi-inbox"></i>

                                        <strong>
                                            No scholars found
                                        </strong>

                                        <small>
                                            There are no recent scholar records.
                                        </small>

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>



    <!-- =====================================================
         RECENT ALLOCATIONS
    ====================================================== -->

    <div class="col-xl-6">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-heading">

                        <div class="dashboard-card-icon success">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                        <div>

                            <h5>
                                Recent Allocations
                            </h5>

                            <p>
                                Latest scholarship allocations
                            </p>

                        </div>

                    </div>

                </div>


                <a
                    href="../allocations/index.php"
                    class="dashboard-view-button success">

                    View All

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <div class="dashboard-table-container">

                <div class="table-responsive">

                    <table class="table dashboard-table">

                        <thead>

                            <tr>

                                <th>
                                    Scholar
                                </th>

                                <th>
                                    Program
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (
                                isset($recentAllocations) &&
                                $recentAllocations instanceof mysqli_result &&
                                $recentAllocations->num_rows > 0
                            ): ?>

                                <?php while (
                                    $row =
                                    $recentAllocations->fetch_assoc()
                                ): ?>

                                    <?php

                                    $allocationStatus =
                                        $row['status']
                                        ?? 'Unknown';

                                    $allocationBadge =
                                        'secondary';

                                    if (
                                        $allocationStatus === 'Ongoing'
                                    ) {

                                        $allocationBadge =
                                            'primary';
                                    } elseif (
                                        $allocationStatus === 'Completed'
                                    ) {

                                        $allocationBadge =
                                            'success';
                                    } elseif (
                                        $allocationStatus === 'Cancelled'
                                    ) {

                                        $allocationBadge =
                                            'danger';
                                    }

                                    $scholarName =
                                        $row['scholar_name']
                                        ?? 'Unknown Scholar';

                                    $programCode =
                                        $row['program_code']
                                        ?? 'N/A';

                                    ?>

                                    <tr>

                                        <td>

                                            <div class="dashboard-person">

                                                <div class="dashboard-avatar allocation">

                                                    <?= strtoupper(
                                                        substr(
                                                            $scholarName,
                                                            0,
                                                            1
                                                        )
                                                    ) ?>

                                                </div>

                                                <div>

                                                    <strong>

                                                        <?= htmlspecialchars(
                                                            $scholarName,
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>

                                                    </strong>

                                                    <small>
                                                        Scholarship allocation
                                                    </small>

                                                </div>

                                            </div>

                                        </td>


                                        <td>

                                            <div class="dashboard-program">

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $programCode,
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>

                                                </strong>

                                            </div>

                                        </td>


                                        <td>

                                            <span
                                                class="dashboard-status <?= $allocationBadge ?>">

                                                <span></span>

                                                <?= htmlspecialchars(
                                                    $allocationStatus,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="3"
                                        class="dashboard-empty">

                                        <i class="bi bi-inbox"></i>

                                        <strong>
                                            No allocations found
                                        </strong>

                                        <small>
                                            There are no recent allocation records.
                                        </small>

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     QUICK ACTIONS
========================================================= -->

<div class="dashboard-card dashboard-quick-actions">

    <div class="dashboard-card-header">

        <div>

            <div class="dashboard-card-heading">

                <div class="dashboard-card-icon warning">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>

                <div>

                    <h5>
                        Quick Actions
                    </h5>

                    <p>
                        Frequently used system functions
                    </p>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-3">

        <!-- SCHOLARS -->

        <div class="col-xl-3 col-md-6">

            <a
                href="../scholars/index.php"
                class="dashboard-action-card">

                <div class="dashboard-action-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="dashboard-action-content">

                    <strong>
                        Manage Scholars
                    </strong>

                    <span>
                        View and manage scholar records
                    </span>

                </div>

                <i class="bi bi-arrow-up-right dashboard-action-arrow"></i>

            </a>

        </div>


        <!-- ALLOCATIONS -->

        <div class="col-xl-3 col-md-6">

            <a
                href="../allocations/index.php"
                class="dashboard-action-card">

                <div class="dashboard-action-icon success">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <div class="dashboard-action-content">

                    <strong>
                        Manage Allocations
                    </strong>

                    <span>
                        Manage scholarship allocations
                    </span>

                </div>

                <i class="bi bi-arrow-up-right dashboard-action-arrow"></i>

            </a>

        </div>


        <!-- PROGRAMS -->

        <div class="col-xl-3 col-md-6">

            <a
                href="../programs/index.php"
                class="dashboard-action-card">

                <div class="dashboard-action-icon warning">
                    <i class="bi bi-book-fill"></i>
                </div>

                <div class="dashboard-action-content">

                    <strong>
                        Training Programs
                    </strong>

                    <span>
                        Manage available programs
                    </span>

                </div>

                <i class="bi bi-arrow-up-right dashboard-action-arrow"></i>

            </a>

        </div>


        <!-- REPORTS -->

        <div class="col-xl-3 col-md-6">

            <a
                href="../reports/index.php"
                class="dashboard-action-card">

                <div class="dashboard-action-icon info">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>

                <div class="dashboard-action-content">

                    <strong>
                        Reports
                    </strong>

                    <span>
                        View reports and statistics
                    </span>

                </div>

                <i class="bi bi-arrow-up-right dashboard-action-arrow"></i>

            </a>

        </div>

    </div>

</div>


<!-- =========================================================
     DASHBOARD CHARTS
========================================================= -->

<div class="row g-4 dashboard-section">


    <!-- SCHOLAR STATUS -->

    <div class="col-xl-6">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-heading">

                        <div class="dashboard-card-icon primary">
                            <i class="bi bi-pie-chart-fill"></i>
                        </div>

                        <div>

                            <h5>
                                Scholar Status
                            </h5>

                            <p>
                                Overview of scholar activity
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div class="dashboard-chart">

                <canvas id="statusChart"></canvas>

            </div>

        </div>

    </div>


    <!-- SYSTEM RECORDS -->

    <div class="col-xl-6">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-heading">

                        <div class="dashboard-card-icon success">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>

                        <div>

                            <h5>
                                System Records
                            </h5>

                            <p>
                                Current system statistics
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div class="dashboard-chart">

                <canvas id="recordsChart"></canvas>

            </div>

        </div>

    </div>

</div>