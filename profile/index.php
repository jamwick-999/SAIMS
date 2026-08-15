<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
SELECT
    fullname,
    username,
    role
FROM users
WHERE id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

    <?php include "../includes/navbar.php"; ?>

    <div class="container-fluid mt-4">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    <i class="bi bi-person-circle"></i>

                    My Profile

                </h4>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3 text-center">

                        <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mx-auto"
                            style="width:140px;height:140px;font-size:60px;">

                            <i class="bi bi-person-fill"></i>

                        </div>

                        <h4 class="mt-3">
                            <?= htmlspecialchars($user['fullname']) ?>
                        </h4>

                        <p class="text-muted">
                            <?= htmlspecialchars($user['role']) ?>
                        </p>

                    </div>

                    <div class="col-md-9">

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

                                <th>Role</th>

                                <td><?= htmlspecialchars($user['role']) ?></td>

                            </tr>

                        </table>

                        <a href="change_password.php"
                            class="btn btn-warning">

                            <i class="bi bi-key"></i>

                            Change Password

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include "../includes/footer.php"; ?>