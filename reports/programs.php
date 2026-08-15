<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$type = isset($_GET['type']) ? trim($_GET['type']) : "";

/* ===========================
   DASHBOARD COUNTS
=========================== */

$totalPrograms = $conn->query("
SELECT COUNT(*) total
FROM programs
")->fetch_assoc()['total'];

$totalQualifications = $conn->query("
SELECT COUNT(DISTINCT qualification) total
FROM programs
")->fetch_assoc()['total'];

$totalScholarshipTypes = $conn->query("
SELECT COUNT(DISTINCT scholarship_type) total
FROM programs
")->fetch_assoc()['total'];

/* ===========================
   MAIN QUERY
=========================== */

$sql = "
SELECT *
FROM programs
WHERE 1=1
";

if($search!=""){

    $search = $conn->real_escape_string($search);

    $sql .= "
    AND(
        program_code LIKE '%$search%'
        OR qualification LIKE '%$search%'
    )
    ";

}

if($type!=""){

    $type = $conn->real_escape_string($type);

    $sql .= " AND scholarship_type='$type'";

}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<h2 class="fw-bold mb-4">

<i class="bi bi-book-fill"></i>

Training Programs Report

</h2>

<div class="row g-3 mb-4">

<div class="col-lg-4">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h6>Total Programs</h6>

<h2><?= $totalPrograms ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h6>Qualifications</h6>

<h2><?= $totalQualifications ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-warning text-dark shadow">

<div class="card-body text-center">

<h6>Scholarship Types</h6>

<h2><?= $totalScholarshipTypes ?></h2>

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
placeholder="Search Program..."
value="<?= htmlspecialchars($search) ?>">

</div>


<div class="col-md-3">

<select name="type" class="form-select">

<option value="">All Scholarship Type</option>

<?php

$types = $conn->query("
SELECT DISTINCT scholarship_type 
FROM programs
ORDER BY scholarship_type
");

while($t = $types->fetch_assoc()):

?>

<option value="<?= htmlspecialchars($t['scholarship_type']) ?>"
<?= ($type==$t['scholarship_type'])?'selected':'' ?>>

<?= htmlspecialchars($t['scholarship_type']) ?>

</option>

<?php endwhile; ?>

</select>

</div>


<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>


<div class="col-md-2">

<a href="programs.php" class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>


<div class="mb-3">

<a href="print.php?report=programs"
class="btn btn-success">

<i class="bi bi-printer"></i>

Print

</a>


<a href="export_pdf.php?report=programs"
class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

</div>


<div class="table-responsive">

<table class="table table-hover table-bordered">


<thead class="table-success">

<tr>

<th>Program Code</th>

<th>Qualification</th>

<th>Duration</th>

<th>Scholarship Type</th>

</tr>

</thead>


<tbody>


<?php if($result && $result->num_rows > 0): ?>


<?php while($row=$result->fetch_assoc()): ?>


<tr>


<td>

<?= htmlspecialchars($row['program_code']) ?>

</td>


<td>

<?= htmlspecialchars($row['qualification']) ?>

</td>


<td>

<?= htmlspecialchars($row['duration']) ?>

</td>


<td>

<span class="badge bg-success">

<?= htmlspecialchars($row['scholarship_type']) ?>

</span>

</td>


</tr>


<?php endwhile; ?>


<?php else: ?>


<tr>

<td colspan="4" class="text-center">

No programs found.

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