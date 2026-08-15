<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT *
        FROM users
        WHERE fullname LIKE ?
        OR username LIKE ?
        OR email LIKE ?
        OR role LIKE ?
        ORDER BY id DESC
    ");

    $keyword = "%{$search}%";

    $stmt->bind_param("ssss", $keyword, $keyword, $keyword, $keyword);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");

}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">

<h3>User Management</h3>

<div class="d-flex">

<form method="GET" class="me-2">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search user..."
value="<?= htmlspecialchars($search) ?>">

<button class="btn btn-primary">
<i class="bi bi-search"></i>
</button>

</div>

</form>

<a href="add.php" class="btn btn-success">
<i class="bi bi-person-plus"></i>
Add User
</a>

</div>

</div>

<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">
User added successfully!
</div>

<?php endif; ?>

<div class="card">

<div class="card-body">

<table class="table table-hover table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th width="180">Actions</th>

</tr>
</thead>

<tbody>

<?php if($result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['fullname']) ?></td>

<td><?= htmlspecialchars($row['username']) ?></td>

<td><?= htmlspecialchars($row['email']) ?></td>

<td><?= htmlspecialchars($row['role']) ?></td>

<td>

<?php if($row['status']=="Active"): ?>

<span class="badge bg-success">
Active
</span>

<?php else: ?>

<span class="badge bg-danger">
Inactive
</span>

<?php endif; ?>

</td>

<td>

<a href="view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
<i class="bi bi-eye"></i>
</a>

<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this user?');">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center">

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

<?php include "../includes/footer.php"; ?>