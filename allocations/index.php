<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";


// ======================================================
// SUCCESS MESSAGE
// ======================================================

$success = "";

if (isset($_GET["success"]) && $_GET["success"] == "1") {
    $success = "Scholarship allocation saved successfully.";
}


// ======================================================
// GET ALLOCATIONS
// ======================================================

$sql = "
    SELECT
        a.id,
        a.start_date,
        a.end_date,
        a.training_center,
        a.status,
        a.remarks,
        a.created_at,

        s.scholar_no,
        s.firstname,
        s.middlename,
        s.lastname,

       p.id AS program_id,
        p.qualification

    FROM allocations a

    INNER JOIN scholars s
        ON a.scholar_id = s.id

    INNER JOIN programs p
        ON a.program_id = p.id

    ORDER BY a.id DESC
";

$result = $conn->query($sql);


// ======================================================
// HEADER
// ======================================================

include "../includes/header.php";


// ======================================================
// SIDEBAR
// ======================================================

include "../includes/sidebar.php";

?>


<div class="content">

    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <!-- ==================================================
             PAGE HEADER
        =================================================== -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="fw-bold mb-1">

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Scholarship Allocations

                </h3>

                <p class="text-muted mb-0">

                    Manage scholarship allocations and training assignments.

                </p>

            </div>


            <a
                href="add.php"
                class="btn btn-primary">

                <i class="bi bi-plus-circle me-1"></i>

                Add Allocation

            </a>

        </div>



        <!-- ==================================================
             SUCCESS MESSAGE
        =================================================== -->

        <?php if (!empty($success)): ?>

            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>

                <?= htmlspecialchars($success) ?>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

        <?php endif; ?>



        <!-- ==================================================
             ALLOCATION TABLE
        =================================================== -->

        <div class="card shadow-sm">


            <div class="card-header bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">

                        <i class="bi bi-list-check me-2"></i>

                        Allocation Records

                    </h5>


                    <span class="badge bg-light text-primary">

                        <?= $result ? $result->num_rows : 0 ?>

                        Records

                    </span>

                </div>

            </div>



            <div class="card-body">


                <div class="table-responsive">


                    <table class="table table-bordered table-hover align-middle">


                        <thead class="table-light">

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Scholar
                                </th>

                                <th>
                                    Training Program
                                </th>

                                <th>
                                    Training Period
                                </th>

                                <th>
                                    Training Center
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Remarks
                                </th>

                                <th class="text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php if ($result && $result->num_rows > 0): ?>


                                <?php $counter = 1; ?>


                                <?php while ($row = $result->fetch_assoc()): ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <!-- PROGRAM -->

                                        <td>

                                            <div class="fw-semibold">

                                                <?= htmlspecialchars(
                                                    $row["program_code"] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </div>

                                            <small class="text-muted">

                                                <?= htmlspecialchars(
                                                    $row["qualification"] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </small>

                                        </td>
                                        <!-- TRAINING PERIOD -->

                                        <td>

                                            <div>

                                                <i class="bi bi-calendar-event me-1"></i>

                                                <?= date(
                                                    "M d, Y",
                                                    strtotime($row["start_date"])
                                                ) ?>

                                            </div>


                                            <div class="text-muted">

                                                <i class="bi bi-arrow-down me-1"></i>

                                                <?= date(
                                                    "M d, Y",
                                                    strtotime($row["end_date"])
                                                ) ?>

                                            </div>

                                        </td>



                                        <!-- TRAINING CENTER -->

                                        <td>

                                            <i class="bi bi-building me-1"></i>

                                            <?= htmlspecialchars(
                                                $row["training_center"]
                                            ) ?>

                                        </td>



                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            $statusClass = "secondary";

                                            if ($row["status"] === "Ongoing") {
                                                $statusClass = "primary";
                                            }

                                            if ($row["status"] === "Completed") {
                                                $statusClass = "success";
                                            }

                                            if ($row["status"] === "Cancelled") {
                                                $statusClass = "danger";
                                            }

                                            ?>


                                            <span
                                                class="badge bg-<?= $statusClass ?>">

                                                <?= htmlspecialchars(
                                                    $row["status"]
                                                ) ?>

                                            </span>

                                        </td>



                                        <!-- REMARKS -->

                                        <td>

                                            <?php if (!empty($row["remarks"])): ?>

                                                <?= htmlspecialchars(
                                                    $row["remarks"]
                                                ) ?>

                                            <?php else: ?>

                                                <span class="text-muted">

                                                    No remarks

                                                </span>

                                            <?php endif; ?>

                                        </td>



                                        <!-- ACTIONS -->

                                        <td class="text-center">

                                            <div
                                                class="btn-group"
                                                role="group">


                                                <!-- VIEW -->

                                                <a
                                                    href="view.php?id=<?= (int) $row["id"] ?>"
                                                    class="btn btn-info btn-sm"
                                                    title="View Allocation">

                                                    <i class="bi bi-eye"></i>

                                                </a>



                                                <!-- EDIT -->

                                                <a
                                                    href="edit.php?id=<?= (int) $row["id"] ?>"
                                                    class="btn btn-warning btn-sm"
                                                    title="Edit Allocation">

                                                    <i class="bi bi-pencil"></i>

                                                </a>



                                                <!-- DELETE -->

                                                <a
                                                    href="delete.php?id=<?= (int) $row["id"] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    title="Delete Allocation"
                                                    onclick="return confirm('Are you sure you want to delete this allocation?');">

                                                    <i class="bi bi-trash"></i>

                                                </a>


                                            </div>

                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                            <?php else: ?>


                                <!-- NO RECORDS -->

                                <tr>

                                    <td
                                        colspan="8"
                                        class="text-center py-5">

                                        <div class="text-muted">


                                            <i
                                                class="bi bi-inbox"
                                                style="font-size: 50px;"></i>


                                            <h5 class="mt-3">

                                                No allocations found

                                            </h5>


                                            <p>

                                                Add your first scholarship allocation.

                                            </p>


                                            <a
                                                href="add.php"
                                                class="btn btn-primary">

                                                <i class="bi bi-plus-circle me-1"></i>

                                                Add Allocation

                                            </a>


                                        </div>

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