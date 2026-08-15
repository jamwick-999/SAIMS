<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
<i class="bi bi-file-earmark-bar-graph"></i>
Reports Module
</h2>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="card shadow h-100">

<div class="card-body text-center">

<i class="bi bi-people-fill display-3 text-primary"></i>

<h4 class="mt-3">Scholars Report</h4>

<p class="text-muted">
View all scholars.
</p>

<a href="scholars.php" class="btn btn-primary w-100">
Open Report
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card shadow h-100">

<div class="card-body text-center">

<i class="bi bi-book-fill display-3 text-success"></i>

<h4 class="mt-3">Programs Report</h4>

<p class="text-muted">
View all training programs.
</p>

<a href="programs.php" class="btn btn-success w-100">
Open Report
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card shadow h-100">

<div class="card-body text-center">

<i class="bi bi-mortarboard-fill display-3 text-warning"></i>

<h4 class="mt-3">Allocation Report</h4>

<p class="text-muted">
View scholarship allocations.
</p>

<a href="allocations.php" class="btn btn-warning w-100">
Open Report
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card shadow h-100">

<div class="card-body text-center">

<i class="bi bi-person-badge-fill display-3 text-danger"></i>

<h4 class="mt-3">Users Report</h4>

<p class="text-muted">
View registered users.
</p>

<a href="users.php" class="btn btn-danger w-100">
Open Report
</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>