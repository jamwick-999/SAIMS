<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| GET ALLOCATION ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| GET ALLOCATION
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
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
        s.sex,
        s.birthdate,
        s.contact_no,
        s.email,
        s.address,

        p.program_code,
        p.qualification,
        p.duration,
        p.scholarship_type

    FROM allocations a

    INNER JOIN scholars s
        ON a.scholar_id = s.id

    INNER JOIN programs p
        ON a.program_id = p.id

    WHERE a.id = ?

    LIMIT 1
");

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$allocation = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| ALLOCATION NOT FOUND
|--------------------------------------------------------------------------
*/

if (!$allocation) {
    header("Location: index.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| STATUS COLOR
|--------------------------------------------------------------------------
*/

$statusClass = "secondary";

if ($allocation["status"] === "Ongoing") {
    $statusClass = "primary";
}

if ($allocation["status"] === "Completed") {
    $statusClass = "success";
}

if ($allocation["status"] === "Cancelled") {
    $statusClass = "danger";
}


/*
|--------------------------------------------------------------------------
| FULL SCHOLAR NAME
|--------------------------------------------------------------------------
*/

$scholarName = trim(
    $allocation["firstname"] .
        " " .
        $allocation["middlename"] .
        " " .
        $allocation["lastname"]
);


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

include "../includes/header.php";

include "../includes/sidebar.php";

?>


<div class="content">

    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <!-- PAGE HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="fw-bold mb-1">

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Allocation Details

                </h3>

                <p class="text-muted mb-0">

                    View scholarship allocation information.

                </p>

            </div>


            <div>

                <a
                    href="edit.php?id=<?= (int) $allocation["id"] ?>"
                    class="btn btn-warning">

                    <i class="bi bi-pencil me-1"></i>

                    Edit

                </a>


                <a
                    href="index.php"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back

                </a>

            </div>

        </div>



        <!-- ALLOCATION INFORMATION -->

        <div class="row g-4">


            <!-- SCHOLAR -->

            <div class="col-lg-6">

                <div class="card shadow-sm h-100">

                    <div class="card-header bg-primary text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-person-fill me-2"></i>

                            Scholar Information

                        </h5>

                    </div>


                    <div class="card-body">


                        <div class="mb-3">

                            <small class="text-muted">
                                Scholar Number
                            </small>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $allocation["scholar_no"]
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Full Name
                            </small>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $scholarName
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Sex
                            </small>

                            <div>

                                <?= htmlspecialchars(
                                    $allocation["sex"]
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Birthdate
                            </small>

                            <div>

                                <?= !empty($allocation["birthdate"])
                                    ? date(
                                        "F d, Y",
                                        strtotime(
                                            $allocation["birthdate"]
                                        )
                                    )
                                    : "Not provided"
                                ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Contact Number
                            </small>

                            <div>

                                <?= htmlspecialchars(
                                    $allocation["contact_no"]
                                        ?: "Not provided"
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Email
                            </small>

                            <div>

                                <?= htmlspecialchars(
                                    $allocation["email"]
                                        ?: "Not provided"
                                ) ?>

                            </div>

                        </div>


                        <div>

                            <small class="text-muted">
                                Address
                            </small>

                            <div>

                                <?= htmlspecialchars(
                                    $allocation["address"]
                                        ?: "Not provided"
                                ) ?>

                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- PROGRAM -->

            <div class="col-lg-6">

                <div class="card shadow-sm h-100">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-book-fill me-2"></i>

                            Training Program

                        </h5>

                    </div>


                    <div class="card-body">


                        <div class="mb-3">

                            <small class="text-muted">
                                Program Code
                            </small>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $allocation["program_code"]
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Qualification
                            </small>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $allocation["qualification"]
                                ) ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Duration
                            </small>

                            <div>

                                <?= htmlspecialchars(
                                    $allocation["duration"]
                                ) ?>

                            </div>

                        </div>


                        <div>

                            <small class="text-muted">
                                Scholarship Type
                            </small>

                            <div>

                                <span class="badge bg-info text-dark">

                                    <?= htmlspecialchars(
                                        $allocation["scholarship_type"]
                                    ) ?>

                                </span>

                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- ALLOCATION DETAILS -->

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-header bg-warning">

                        <h5 class="mb-0">

                            <i class="bi bi-clipboard-check me-2"></i>

                            Allocation Details

                        </h5>

                    </div>


                    <div class="card-body">


                        <div class="row">


                            <div class="col-md-3 mb-3">

                                <small class="text-muted">
                                    Start Date
                                </small>

                                <div class="fw-semibold">

                                    <?= date(
                                        "F d, Y",
                                        strtotime(
                                            $allocation["start_date"]
                                        )
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-3 mb-3">

                                <small class="text-muted">
                                    End Date
                                </small>

                                <div class="fw-semibold">

                                    <?= date(
                                        "F d, Y",
                                        strtotime(
                                            $allocation["end_date"]
                                        )
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-3 mb-3">

                                <small class="text-muted">
                                    Training Center
                                </small>

                                <div class="fw-semibold">

                                    <i class="bi bi-building me-1"></i>

                                    <?= htmlspecialchars(
                                        $allocation["training_center"]
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-3 mb-3">

                                <small class="text-muted">
                                    Status
                                </small>

                                <div>

                                    <span
                                        class="badge bg-<?= $statusClass ?>">

                                        <?= htmlspecialchars(
                                            $allocation["status"]
                                        ) ?>

                                    </span>

                                </div>

                            </div>


                            <div class="col-12">

                                <hr>

                                <small class="text-muted">
                                    Remarks
                                </small>

                                <p class="mt-2 mb-0">

                                    <?= !empty($allocation["remarks"])
                                        ? nl2br(
                                            htmlspecialchars(
                                                $allocation["remarks"]
                                            )
                                        )
                                        : "No remarks."
                                    ?>

                                </p>

                            </div>


                        </div>

                    </div>

                </div>

            </div>



            <!-- CREATED DATE -->

            <div class="col-12">

                <div class="text-muted small">

                    <i class="bi bi-clock me-1"></i>

                    Allocation created:

                    <?= date(
                        "F d, Y h:i A",
                        strtotime(
                            $allocation["created_at"]
                        )
                    ) ?>

                </div>

            </div>


        </div>

    </div>

</div>


<?php include "../includes/footer.php"; ?>