<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("SELECT * FROM programs ORDER BY id DESC");

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Training Programs</h3>

    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Program
    </a>

</div>

<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

    Program added successfully!

    <button class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php endif; ?>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>Program Code</th>
<th>Qualification</th>
<th>Duration</th>
<th>Scholarship Type</th>
<th width="180">Actions</th>

</tr>

</thead>

<tbody>

<?php if($result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($row['program_code']) ?></td>

<td><?= htmlspecialchars($row['qualification']) ?></td>

<td><?= htmlspecialchars($row['duration']) ?></td>

<td><?= htmlspecialchars($row['scholarship_type']) ?></td>

<td>

<a href="view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
<i class="bi bi-eye"></i>
</a>

<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this program?');">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5" class="text-center">

No training programs found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>