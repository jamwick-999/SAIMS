<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM programs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Program not found.");
}

$program = $result->fetch_assoc();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header bg-info text-white">

<h4 class="mb-0">
<i class="bi bi-book"></i>
Training Program Details
</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
<th width="250">Program Code</th>
<td><?= htmlspecialchars($program["program_code"]) ?></td>
</tr>

<tr>
<th>Qualification</th>
<td><?= htmlspecialchars($program["qualification"]) ?></td>
</tr>

<tr>
<th>Duration</th>
<td><?= htmlspecialchars($program["duration"]) ?></td>
</tr>

<tr>
<th>Scholarship Type</th>
<td><?= htmlspecialchars($program["scholarship_type"]) ?></td>
</tr>

<tr>
<th>Date Created</th>
<td><?= htmlspecialchars($program["created_at"]) ?></td>
</tr>

</table>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i>
Back
</a>

<a href="edit.php?id=<?= $program["id"] ?>" class="btn btn-warning">
<i class="bi bi-pencil"></i>
Edit
</a>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>