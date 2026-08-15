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
$role = isset($_GET['role']) ? trim($_GET['role']) : "";

/* ===========================
   DASHBOARD COUNTS
=========================== */

$totalUsers = $conn->query("
SELECT COUNT(*) total
FROM users
")->fetch_assoc()['total'];

$totalAdmins = $conn->query("
SELECT COUNT(*) total
FROM users
WHERE role='Administrator'
")->fetch_assoc()['total'];

$totalStaff = $conn->query("
SELECT COUNT(*) total
FROM users
WHERE role='Staff'
")->fetch_assoc()['total'];

/* ===========================
   MAIN QUERY
=========================== */

$sql = "
SELECT *
FROM users
WHERE 1=1
";

if($search!=""){

    $search = $conn->real_escape_string($search);

    $sql .= "
    AND(
        fullname LIKE '%$search%'
        OR username LIKE '%$search%'
    )
    ";

}

if($role!=""){

    $role = $conn->real_escape_string($role);

    $sql .= " AND role='$role'";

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

<i class="bi bi-person-badge-fill"></i>

Users Report

</h2>

<div class="row g-3 mb-4">

<div class="col-lg-4">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h6>Total Users</h6>

<h2><?= $totalUsers ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h6>Administrators</h6>

<h2><?= $totalAdmins ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-warning text-dark shadow">

<div class="card-body text-center">

<h6>Staff</h6>

<h2><?= $totalStaff ?></h2>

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
placeholder="Search User..."
value="<?= htmlspecialchars($search) ?>">

</div>

<div class="col-md-3">

<select
name="role"
class="form-select">

<option value="">All Roles</option>

<option value="Administrator"
<?= $role=="Administrator"?"selected":"" ?>>

Administrator

</option>

<option value="Staff"
<?= $role=="Staff"?"selected":"" ?>>

Staff

</option>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a href="users.php"
class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

<div class="mb-3">

<a
href="print.php?report=users"
class="btn btn-success">

<i class="bi bi-printer"></i>

Print

</a>

<a
href="export_pdf.php?report=users"
class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

</div>

<div class="table-responsive">

<table class="table table-hover table-bordered">

<thead class="table-danger">

<tr>

<th>Full Name</th>

<th>Username</th>

<th>Role</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td>

<?= htmlspecialchars($row['fullname']) ?>

</td>

<td>

<?= htmlspecialchars($row['username']) ?>

</td>

<td>

<?php

$badge = "secondary";

switch($row['role']){

case "Administrator":

$badge="danger";

break;

case "Staff":

$badge="primary";

break;

}

?>

<span class="badge bg-<?= $badge ?>">

<?= htmlspecialchars($row['role']) ?>

</span>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="3" class="text-center">

No users found.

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