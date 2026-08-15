<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

/* ===========================
   SEARCH & FILTER
=========================== */

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$status = isset($_GET['status']) ? trim($_GET['status']) : "";

/* ===========================
   DASHBOARD COUNTS
=========================== */

$totalScholars = $conn->query("
SELECT COUNT(*) total
FROM scholars
")->fetch_assoc()['total'];

$activeScholars = $conn->query("
SELECT COUNT(*) total
FROM scholars
WHERE status='Active'
")->fetch_assoc()['total'];

$completedScholars = $conn->query("
SELECT COUNT(*) total
FROM scholars
WHERE status='Completed'
")->fetch_assoc()['total'];

$droppedScholars = $conn->query("
SELECT COUNT(*) total
FROM scholars
WHERE status='Dropped'
")->fetch_assoc()['total'];

/* ===========================
   MAIN QUERY
=========================== */

$sql = "
SELECT *
FROM scholars
WHERE 1=1
";

if($search!=""){

    $search = $conn->real_escape_string($search);

    $sql .= "
    AND(
        scholar_no LIKE '%$search%'
        OR firstname LIKE '%$search%'
        OR lastname LIKE '%$search%'
        OR middlename LIKE '%$search%'
    )
    ";

}

if($status!=""){

    $status = $conn->real_escape_string($status);

    $sql .= " AND status='$status'";

}

$sql .= "
ORDER BY id DESC
";

$result = $conn->query($sql);

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<h2 class="fw-bold mb-4">

<i class="bi bi-people-fill"></i>

Scholars Report

</h2>

<div class="row g-3 mb-4">

<div class="col-lg-3">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h6>Total Scholars</h6>

<h2><?= $totalScholars ?></h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h6>Active</h6>

<h2><?= $activeScholars ?></h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card bg-info text-white shadow">

<div class="card-body text-center">

<h6>Completed</h6>

<h2><?= $completedScholars ?></h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card bg-danger text-white shadow">

<div class="card-body text-center">

<h6>Dropped</h6>

<h2><?= $droppedScholars ?></h2>

</div>

</div>

</div>

</div>
<div class="card shadow">

<div class="card-body">

<form method="GET">

<div class="row mb-3">

<div class="col-md-5">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Scholar..."
value="<?= htmlspecialchars($search) ?>">

</div>

<div class="col-md-3">

<select
name="status"
class="form-select">

<option value="">All Status</option>

<option value="Active" <?= $status=="Active"?"selected":"" ?>>Active</option>

<option value="Completed" <?= $status=="Completed"?"selected":"" ?>>Completed</option>

<option value="Dropped" <?= $status=="Dropped"?"selected":"" ?>>Dropped</option>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a href="scholars.php" class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

<div class="mb-3">

<a
href="print.php?report=scholars"
class="btn btn-success">

<i class="bi bi-printer"></i>

Print

</a>

<a
href="export_pdf.php?report=scholars"
class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

</div>

<div class="table-responsive">

<table class="table table-hover table-bordered">

<thead class="table-primary">

<tr>

<th>Scholar No.</th>

<th>Name</th>

<th>Gender</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows>0): ?>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($row['scholar_no']) ?></td>

<td>

<?= htmlspecialchars($row['lastname']) ?>,

<?= htmlspecialchars($row['firstname']) ?>

<?= htmlspecialchars($row['middlename']) ?>

</td>

<td><?= htmlspecialchars($row['sex']) ?></td>

<td>

<?php

$badge="secondary";

switch($row['status']){

case "Active":
$badge="success";
break;

case "Completed":
$badge="primary";
break;

case "Dropped":
$badge="danger";
break;

}

?>

<span class="badge bg-<?= $badge ?>">

<?= htmlspecialchars($row['status']) ?>

</span>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="4" class="text-center">

No scholar records found.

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

<?php include "../includes/footer.php"; ?>