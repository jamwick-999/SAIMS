<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

/* ===========================
   SEARCH
=========================== */

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

/* ===========================
   STATISTICS
=========================== */

$totalAllocations = $conn->query("
SELECT COUNT(*) total
FROM allocations
")->fetch_assoc()['total'];

$totalScholars = $conn->query("
SELECT COUNT(DISTINCT scholar_id) total
FROM allocations
")->fetch_assoc()['total'];

$totalPrograms = $conn->query("
SELECT COUNT(DISTINCT program_id) total
FROM allocations
")->fetch_assoc()['total'];

/* ===========================
   QUERY
=========================== */

$sql = "
SELECT
a.id,

s.scholar_no,

CONCAT(
s.lastname, ', ',
s.firstname, ' ',
IFNULL(s.middlename,'')
) AS scholar_name,

p.program_code,

p.qualification

FROM allocations a

INNER JOIN scholars s
ON a.scholar_id = s.id

INNER JOIN programs p
ON a.program_id = p.id

WHERE 1=1
";

if($search!=""){

$search = $conn->real_escape_string($search);

$sql .= "

AND(

s.scholar_no LIKE '%$search%'

OR s.firstname LIKE '%$search%'

OR s.lastname LIKE '%$search%'

OR p.program_code LIKE '%$search%'

OR p.qualification LIKE '%$search%'

)

";

}

$sql .= "

ORDER BY a.id DESC

";

$result = $conn->query($sql);

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<h2 class="fw-bold mb-4">

<i class="bi bi-mortarboard-fill"></i>

Allocation Report

</h2>

<div class="row g-3 mb-4">

<div class="col-lg-4">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h6>Total Allocations</h6>

<h2><?= $totalAllocations ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h6>Allocated Scholars</h6>

<h2><?= $totalScholars ?></h2>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-warning text-dark shadow">

<div class="card-body text-center">

<h6>Programs Used</h6>

<h2><?= $totalPrograms ?></h2>

</div>

</div>

</div>

</div>
<div class="card shadow">

<div class="card-body">

<form method="GET">

<div class="row mb-3">

<div class="col-md-8">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Scholar or Program..."
value="<?= htmlspecialchars($search) ?>">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a href="allocations.php" class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>


<div class="mb-3">

<a href="print.php?report=allocations"
class="btn btn-success">

<i class="bi bi-printer"></i>

Print

</a>

<a href="export_pdf.php?report=allocations"
class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

</div>


<div class="table-responsive">

<table class="table table-hover table-bordered">

<thead class="table-warning">

<tr>

<th>#</th>

<th>Scholar No.</th>

<th>Scholar Name</th>

<th>Program Code</th>

<th>Qualification</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows > 0): ?>

<?php $count = 1; ?>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $count++ ?></td>

<td><?= htmlspecialchars($row['scholar_no']) ?></td>

<td><?= htmlspecialchars($row['scholar_name']) ?></td>

<td><?= htmlspecialchars($row['program_code']) ?></td>

<td><?= htmlspecialchars($row['qualification']) ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5" class="text-center">

No allocation records found.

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