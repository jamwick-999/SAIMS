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
        SELECT * FROM scholars
        WHERE scholar_no LIKE ?
        OR firstname LIKE ?
        OR lastname LIKE ?
        ORDER BY id DESC
    ");

    $keyword = "%{$search}%";

    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();

    $result = $stmt->get_result();
} else {

    $result = $conn->query("SELECT * FROM scholars ORDER BY id DESC");
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

    <?php include "../includes/navbar.php"; ?>

    <div class="container-fluid mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="mb-0">Scholars</h3>

            <div class="d-flex align-items-center gap-2">

                <form method="GET" class="m-0">
                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search scholar..."
                            value="<?= htmlspecialchars($search) ?>">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>

                    </div>
                </form>

                <a href="add.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i>
                    Add Scholar
                </a>

            </div>

        </div>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Scholar added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Scholar updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Scholar deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle saims-data-table">

                        <thead class="table-primary">

                            <tr>
                                <th>Scholar No.</th>
                                <th>Name</th>
                                <th>Sex</th>
                                <th>Qualification</th>
                                <th>Program</th>
                                <th>Status</th>
                                <th width="180" class="text-center">Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($result->num_rows > 0): ?>

                                <?php while ($row = $result->fetch_assoc()): ?>

                                    <tr>

                                        <td><?= htmlspecialchars($row['scholar_no']) ?></td>

                                        <td>
                                            <?= htmlspecialchars($row['lastname']) ?>,
                                            <?= htmlspecialchars($row['firstname']) ?>
                                            <?= htmlspecialchars($row['middlename']) ?>
                                        </td>

                                        <td><?= htmlspecialchars($row['sex']) ?></td>

                                        <td><?= htmlspecialchars($row['qualification']) ?></td>

                                        <td><?= htmlspecialchars($row['scholarship_program']) ?></td>

                                        <td><?= htmlspecialchars($row['status']) ?></td>

                                        <td class="text-center">

                                            <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <a href="delete.php?id=<?= $row['id'] ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this scholar?');">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        </td>

                                    </tr>
                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No scholars found.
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