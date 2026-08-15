<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($_GET["id"])) {
    die("Scholar not found.");
}

$id = (int)$_GET["id"];

$stmt = $conn->prepare("SELECT * FROM scholars WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Scholar not found.");
}

$scholar = $result->fetch_assoc();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header bg-info text-white">
    <h4>Scholar Profile</h4>
</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
    <th width="250">Scholar Number</th>
    <td><?= htmlspecialchars($scholar['scholar_no']) ?></td>
</tr>

<tr>
    <th>Full Name</th>
    <td>
        <?= htmlspecialchars($scholar['lastname']) ?>,
        <?= htmlspecialchars($scholar['firstname']) ?>
        <?= htmlspecialchars($scholar['middlename']) ?>
    </td>
</tr>

<tr>
    <th>Sex</th>
    <td><?= htmlspecialchars($scholar['sex']) ?></td>
</tr>

<tr>
    <th>Birthdate</th>
    <td><?= htmlspecialchars($scholar['birthdate']) ?></td>
</tr>

<tr>
    <th>Contact Number</th>
    <td><?= htmlspecialchars($scholar['contact_no']) ?></td>
</tr>

<tr>
    <th>Email</th>
    <td><?= htmlspecialchars($scholar['email']) ?></td>
</tr>

<tr>
    <th>Address</th>
    <td><?= htmlspecialchars($scholar['address']) ?></td>
</tr>

<tr>
    <th>Qualification</th>
    <td><?= htmlspecialchars($scholar['qualification']) ?></td>
</tr>

<tr>
    <th>Scholarship Program</th>
    <td><?= htmlspecialchars($scholar['scholarship_program']) ?></td>
</tr>

<tr>
    <th>Status</th>
    <td><?= htmlspecialchars($scholar['status']) ?></td>
</tr>

<tr>
    <th>Date Registered</th>
    <td><?= htmlspecialchars($scholar['created_at']) ?></td>
</tr>

</table>

<a href="index.php" class="btn btn-secondary">
    Back to List
</a>

<a href="edit.php?id=<?= $scholar['id'] ?>" class="btn btn-warning">
    Edit Scholar
</a>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>