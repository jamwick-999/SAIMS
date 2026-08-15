<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header bg-info text-white">
<h4 class="mb-0">
<i class="bi bi-person-circle"></i>
User Details
</h4>
</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
<th width="200">Full Name</th>
<td><?= htmlspecialchars($user['fullname']) ?></td>
</tr>

<tr>
<th>Username</th>
<td><?= htmlspecialchars($user['username']) ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= htmlspecialchars($user['email']) ?></td>
</tr>

<tr>
<th>Role</th>
<td><?= htmlspecialchars($user['role']) ?></td>
</tr>

<tr>
<th>Status</th>
<td><?= htmlspecialchars($user['status']) ?></td>
</tr>

<tr>
<th>Created At</th>
<td><?= htmlspecialchars($user['created_at']) ?></td>
</tr>

</table>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i>
Back
</a>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>