<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("
SELECT *
FROM activity_logs
ORDER BY created_at DESC
");

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h4 class="mb-0">

<i class="bi bi-clock-history"></i>

Activity Logs

</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>Date & Time</th>
<th>User</th>
<th>Module</th>
<th>Activity</th>

</tr>

</thead>

<tbody>

<?php if($result && $result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($row['created_at']) ?></td>

<td><?= htmlspecialchars($row['fullname']) ?></td>

<td><?= htmlspecialchars($row['module']) ?></td>

<td><?= htmlspecialchars($row['action']) ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="4" class="text-center">

No activity logs found.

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