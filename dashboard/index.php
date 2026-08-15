<?php
require_once __DIR__ . '/../config/database.php';
/* =========================================================
   PAGE
========================================================= */

$pageTitle = 'Dashboard';
/* =========================================================
   TOTAL SCHOLARS
========================================================= */

$totalScholars = 0;

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM scholars
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $totalScholars = (int) ($row['total'] ?? 0);

    mysqli_free_result($result);
}


/* =========================================================
   ACTIVE SCHOLARS
========================================================= */

$activeScholars = 0;

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM scholars
    WHERE status = 'Active'
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $activeScholars = (int) ($row['total'] ?? 0);

    mysqli_free_result($result);
}


/* =========================================================
   TOTAL TRAINING PROGRAMS
========================================================= */

$totalPrograms = 0;

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM programs
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $totalPrograms = (int) ($row['total'] ?? 0);

    mysqli_free_result($result);
}


/* =========================================================
   TOTAL ALLOCATIONS
========================================================= */

$totalAllocations = 0;

$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM allocations
");

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $totalAllocations = (int) ($row['total'] ?? 0);

    mysqli_free_result($result);
}


/* =========================================================
   RECENT SCHOLARS
========================================================= */

$recentScholars = false;

$sql = "
    SELECT
        scholar_no,
        firstname,
        lastname,
        status
    FROM scholars
    ORDER BY id DESC
    LIMIT 5
";

$recentScholars = mysqli_query($conn, $sql);


/* =========================================================
   RECENT ALLOCATIONS
========================================================= */

$recentAllocations = false;

$sql = "
    SELECT
        CONCAT(
            s.firstname,
            ' ',
            s.lastname
        ) AS scholar_name,

        p.program_code,

        a.status

    FROM allocations a

    LEFT JOIN scholars s
        ON a.scholar_id = s.id

    LEFT JOIN programs p
        ON a.program_id = p.id

    ORDER BY a.id DESC

    LIMIT 5
";

$recentAllocations = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        TESDA SAIMS - Dashboard
    </title>
    <!-- TESDA FAVICON -->
    <link
        rel="icon"
        type="image/png"
        href="/saims/assets/img/tesda-logo.png?v=9999">

    <link
        rel="shortcut icon"
        type="image/png"
        href="/saims/assets/img/tesda-logo.png?v=9999">


    <!-- =====================================================
         GOOGLE FONT
    ====================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    <!-- =====================================================
         SAIMS GLOBAL CSS
    ====================================================== -->

    <link
        rel="stylesheet"
        href="../assets/css/style.css">


    <!-- =====================================================
         DASHBOARD LAYOUT FIX
    ====================================================== -->

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Poppins', sans-serif;
        }


        body {
            background: #f5f7fb;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .saims-sidebar {
            position: fixed;
            top: 0;
            left: 0;

            width: 260px;
            height: 100vh;

            background: #ffffff;

            border-right: 1px solid #e5e7eb;

            display: flex;
            flex-direction: column;

            z-index: 1050;

            overflow-y: auto;
        }


        /* =====================================================
           SIDEBAR BRAND
        ===================================================== */

        .saims-sidebar-brand {
            flex-shrink: 0;
        }


        /* =====================================================
           SIDEBAR NAVIGATION
        ===================================================== */

        .saims-sidebar-nav {
            display: flex;
            flex-direction: column;
        }


        .saims-nav-item {
            display: flex;
            align-items: center;

            text-decoration: none;

            transition:
                background-color 0.2s ease,
                color 0.2s ease;
        }


        /* =====================================================
           MAIN AREA
        ===================================================== */

        .saims-main {
            margin-left: 260px;
            min-height: 100vh;

            display: flex;
            flex-direction: column;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .saims-content {
            flex: 1;
            padding: 24px;
        }


        /* =====================================================
           DASHBOARD HEADER
        ===================================================== */

        .dashboard-page-header {
            margin-bottom: 24px;
        }


        /* =====================================================
           RESPONSIVE SIDEBAR
        ===================================================== */

        @media (max-width: 991.98px) {

            .saims-sidebar {
                width: 220px;
            }

            .saims-main {
                margin-left: 220px;
            }

        }


        @media (max-width: 767.98px) {

            .saims-sidebar {
                position: relative;

                width: 100%;
                height: auto;

                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }


            .saims-main {
                margin-left: 0;
            }


            .saims-content {
                padding: 16px;
            }

        }
    </style>

</head>


<body>


    <!-- =========================================================
     SIDEBAR
========================================================= -->

    <aside class="saims-sidebar">

        <?php

        require_once __DIR__ . '/../includes/sidebar.php';

        ?>

    </aside>


    <!-- =========================================================
     MAIN AREA
========================================================= -->

    <div class="saims-main">


        <!-- =====================================================
         NAVBAR
    ====================================================== -->

        <?php

        require_once __DIR__ . '/../includes/navbar.php';

        ?>


        <!-- =====================================================
         CONTENT
    ====================================================== -->

        <main class="saims-content">


            <!-- =================================================
             DASHBOARD HEADER
        ================================================== -->




            <!-- =================================================
             STATISTICS
        ================================================== -->

            <section class="dashboard-statistics">

                <div class="row g-3">


                    <!-- TOTAL SCHOLARS -->

                    <div class="col-xl-3 col-md-6">

                        <div class="dashboard-stat-card">

                            <div class="dashboard-stat-info">

                                <span class="dashboard-stat-label">
                                    Total Scholars
                                </span>

                                <h3>
                                    <?= number_format($totalScholars) ?>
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
                                    <?= number_format($activeScholars) ?>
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
                                    <?= number_format($totalPrograms) ?>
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
                                    <?= number_format($totalAllocations) ?>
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

            </section>


            <!-- =================================================
             RECENT RECORDS
        ================================================== -->

            <section class="dashboard-section">

                <div class="row g-4">


                    <!-- =================================================
                     RECENT SCHOLARS
                ================================================== -->

                    <div class="col-xl-6">

                        <div class="dashboard-card">

                            <div class="dashboard-card-header">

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
                                                $recentScholars &&
                                                mysqli_num_rows($recentScholars) > 0
                                            ): ?>

                                                <?php while (
                                                    $row =
                                                    mysqli_fetch_assoc(
                                                        $recentScholars
                                                    )
                                                ): ?>

                                                    <?php

                                                    $scholarNo =
                                                        $row['scholar_no'] ?? 'N/A';

                                                    $firstName =
                                                        $row['firstname'] ?? '';

                                                    $lastName =
                                                        $row['lastname'] ?? '';

                                                    $scholarName =
                                                        trim(
                                                            $lastName .
                                                                ', ' .
                                                                $firstName
                                                        );

                                                    $scholarStatus =
                                                        $row['status'] ?? 'Unknown';


                                                    $statusClass = 'secondary';


                                                    if (
                                                        $scholarStatus === 'Active'
                                                    ) {

                                                        $statusClass = 'success';
                                                    } elseif (
                                                        $scholarStatus === 'Completed'
                                                    ) {

                                                        $statusClass = 'primary';
                                                    } elseif (
                                                        $scholarStatus === 'Dropped'
                                                    ) {

                                                        $statusClass = 'danger';
                                                    }

                                                    ?>

                                                    <tr>

                                                        <td>

                                                            <span
                                                                class="scholar-number">

                                                                <?= htmlspecialchars(
                                                                    $scholarNo,
                                                                    ENT_QUOTES,
                                                                    'UTF-8'
                                                                ) ?>

                                                            </span>

                                                        </td>


                                                        <td>

                                                            <div
                                                                class="dashboard-person">

                                                                <div
                                                                    class="dashboard-avatar">

                                                                    <?= htmlspecialchars(
                                                                        strtoupper(
                                                                            substr(
                                                                                $firstName,
                                                                                0,
                                                                                1
                                                                            )
                                                                        ),
                                                                        ENT_QUOTES,
                                                                        'UTF-8'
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

                                                        <i
                                                            class="bi bi-inbox">
                                                        </i>

                                                        <strong>
                                                            No scholars found
                                                        </strong>

                                                        <small>
                                                            There are no recent
                                                            scholar records.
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


                    <!-- =================================================
                     RECENT ALLOCATIONS
                ================================================== -->

                    <div class="col-xl-6">

                        <div class="dashboard-card">

                            <div class="dashboard-card-header">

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
                                                $recentAllocations &&
                                                mysqli_num_rows(
                                                    $recentAllocations
                                                ) > 0
                                            ): ?>

                                                <?php while (
                                                    $row =
                                                    mysqli_fetch_assoc(
                                                        $recentAllocations
                                                    )
                                                ): ?>

                                                    <?php

                                                    $allocationStatus =
                                                        $row['status'] ?? 'Unknown';


                                                    $allocationBadge =
                                                        'secondary';


                                                    if (
                                                        $allocationStatus ===
                                                        'Ongoing'
                                                    ) {

                                                        $allocationBadge =
                                                            'primary';
                                                    } elseif (
                                                        $allocationStatus ===
                                                        'Completed'
                                                    ) {

                                                        $allocationBadge =
                                                            'success';
                                                    } elseif (
                                                        $allocationStatus ===
                                                        'Cancelled'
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

                                                            <div
                                                                class="dashboard-person">

                                                                <div
                                                                    class="dashboard-avatar allocation">

                                                                    <?= htmlspecialchars(
                                                                        strtoupper(
                                                                            substr(
                                                                                $scholarName,
                                                                                0,
                                                                                1
                                                                            )
                                                                        ),
                                                                        ENT_QUOTES,
                                                                        'UTF-8'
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
                                                                        Scholarship
                                                                        allocation
                                                                    </small>

                                                                </div>

                                                            </div>

                                                        </td>


                                                        <td>

                                                            <div
                                                                class="dashboard-program">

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

                                                        <i
                                                            class="bi bi-inbox">
                                                        </i>

                                                        <strong>
                                                            No allocations found
                                                        </strong>

                                                        <small>
                                                            There are no recent
                                                            allocation records.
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

            </section>
            <section class="dashboard-section">

                <div class="dashboard-card">

                    <div class="dashboard-card-header">

                        <div class="dashboard-card-heading">

                            <div class="dashboard-card-icon warning">

                                <i class="bi bi-lightning-charge-fill"></i>

                            </div>

                            <div>

                                <h5>
                                </h5>

                                <p>
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="dashboard-action-container">

                        <div class="row g-3">


                            <!-- SCHOLARS -->

                            <div class="col-xl-3 col-md-6">

                                <a
                                    href="../scholars/index.php"
                                    class="dashboard-action-card">

                                    <div
                                        class="dashboard-action-icon primary">

                                        <i class="bi bi-people-fill"></i>

                                    </div>


                                    <div
                                        class="dashboard-action-content">

                                        <strong>
                                            Manage Scholars
                                        </strong>

                                        <span>
                                            View and manage scholar records
                                        </span>

                                    </div>


                                    <i
                                        class="bi bi-arrow-up-right dashboard-action-arrow">
                                    </i>

                                </a>

                            </div>


                            <!-- ALLOCATIONS -->

                            <div class="col-xl-3 col-md-6">

                                <a
                                    href="../allocations/index.php"
                                    class="dashboard-action-card">

                                    <div
                                        class="dashboard-action-icon success">

                                        <i
                                            class="bi bi-mortarboard-fill">
                                        </i>

                                    </div>


                                    <div
                                        class="dashboard-action-content">

                                        <strong>
                                            Manage Allocations
                                        </strong>

                                        <span>
                                            Manage scholarship allocations
                                        </span>

                                    </div>


                                    <i
                                        class="bi bi-arrow-up-right dashboard-action-arrow">
                                    </i>

                                </a>

                            </div>


                            <!-- PROGRAMS -->

                            <div class="col-xl-3 col-md-6">

                                <a
                                    href="../programs/index.php"
                                    class="dashboard-action-card">

                                    <div
                                        class="dashboard-action-icon warning">

                                        <i class="bi bi-book-fill"></i>

                                    </div>


                                    <div
                                        class="dashboard-action-content">

                                        <strong>
                                            Training Programs
                                        </strong>

                                        <span>
                                            Manage available programs
                                        </span>

                                    </div>


                                    <i
                                        class="bi bi-arrow-up-right dashboard-action-arrow">
                                    </i>

                                </a>

                            </div>


                            <!-- REPORTS -->

                            <div class="col-xl-3 col-md-6">

                                <a
                                    href="../reports/index.php"
                                    class="dashboard-action-card">

                                    <div
                                        class="dashboard-action-icon info">

                                        <i class="bi bi-bar-chart-fill"></i>

                                    </div>


                                    <div
                                        class="dashboard-action-content">

                                        <strong>
                                            Reports
                                        </strong>

                                        <span>
                                            View reports and statistics
                                        </span>

                                    </div>


                                    <i
                                        class="bi bi-arrow-up-right dashboard-action-arrow">
                                    </i>

                                </a>

                            </div>


                        </div>

                    </div>

                </div>

            </section>


            <!-- =================================================
             CHARTS
        ================================================== -->

            <section class="dashboard-section">

                <div class="row g-4">


                    <!-- SCHOLAR STATUS -->

                    <div class="col-xl-6">

                        <div class="dashboard-card">

                            <div class="dashboard-card-header">

                                <div class="dashboard-card-heading">

                                    <div
                                        class="dashboard-card-icon primary">

                                        <i
                                            class="bi bi-pie-chart-fill">
                                        </i>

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


                            <div class="dashboard-chart">

                                <canvas id="statusChart"></canvas>

                            </div>

                        </div>

                    </div>


                    <!-- SYSTEM RECORDS -->

                    <div class="col-xl-6">

                        <div class="dashboard-card">

                            <div class="dashboard-card-header">

                                <div class="dashboard-card-heading">

                                    <div
                                        class="dashboard-card-icon success">

                                        <i
                                            class="bi bi-bar-chart-fill">
                                        </i>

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


                            <div class="dashboard-chart">

                                <canvas id="recordsChart"></canvas>

                            </div>

                        </div>

                    </div>


                </div>

            </section>


        </main>


        <!-- =====================================================
         FOOTER
    ====================================================== -->

        <?php

        require_once __DIR__ . '/../includes/footer.php';

        ?>


    </div>


    <!-- =========================================================
     CHART.JS
========================================================= -->

    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js">
    </script>


    <!-- =========================================================
     DASHBOARD CHARTS
========================================================= -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            /* =====================================================
               SCHOLAR STATUS CHART
            ===================================================== */

            const statusCanvas =
                document.getElementById('statusChart');


            if (statusCanvas) {

                new Chart(statusCanvas, {

                    type: 'doughnut',

                    data: {

                        labels: [
                            'Active',
                            'Completed',
                            'Dropped'
                        ],

                        datasets: [{

                            data: [

                                <?= (int) $activeScholars ?>,

                                0,

                                0

                            ]

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                position: 'bottom'
                            }

                        }

                    }

                });

            }


            /* =====================================================
               SYSTEM RECORDS CHART
            ===================================================== */

            const recordsCanvas =
                document.getElementById('recordsChart');


            if (recordsCanvas) {

                new Chart(recordsCanvas, {

                    type: 'bar',

                    data: {

                        labels: [
                            'Scholars',
                            'Programs',
                            'Allocations'
                        ],

                        datasets: [{

                            label: 'Total',

                            data: [

                                <?= (int) $totalScholars ?>,

                                <?= (int) $totalPrograms ?>,

                                <?= (int) $totalAllocations ?>

                            ]

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                display: false
                            }

                        },

                        scales: {

                            y: {

                                beginAtZero: true,

                                ticks: {
                                    precision: 0
                                }

                            }

                        }

                    }

                });

            }

        });
    </script>


</body>

</html>