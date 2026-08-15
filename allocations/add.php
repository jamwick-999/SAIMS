<?php

session_start();

/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| NOTIFICATION FUNCTIONS
|--------------------------------------------------------------------------
*/

require_once "../includes/notifications.php";


$error = "";


/*
|--------------------------------------------------------------------------
| GET SCHOLARS
|--------------------------------------------------------------------------
*/

$scholars = $conn->query("
    SELECT
        id,
        scholar_no,
        firstname,
        middlename,
        lastname
    FROM scholars
    ORDER BY lastname ASC, firstname ASC
");


/*
|--------------------------------------------------------------------------
| GET TRAINING PROGRAMS
|--------------------------------------------------------------------------
*/

$programs = $conn->query("
    SELECT
        id,
        program_code,
        qualification
    FROM programs
    ORDER BY program_code ASC
");


/*
|--------------------------------------------------------------------------
| SAVE ALLOCATION
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
    |--------------------------------------------------------------------------
    | GET FORM DATA
    |--------------------------------------------------------------------------
    */

    $scholar_id = isset($_POST["scholar_id"])
        ? (int) $_POST["scholar_id"]
        : 0;

    $program_id = isset($_POST["program_id"])
        ? (int) $_POST["program_id"]
        : 0;

    $start_date = trim($_POST["start_date"] ?? "");

    $end_date = trim($_POST["end_date"] ?? "");

    $training_center = trim(
        $_POST["training_center"] ?? ""
    );

    $status = trim(
        $_POST["status"] ?? "Ongoing"
    );

    $remarks = trim(
        $_POST["remarks"] ?? ""
    );


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if ($scholar_id <= 0) {

        $error = "Please select a scholar.";
    } elseif ($program_id <= 0) {

        $error = "Please select a training program.";
    } elseif (empty($start_date)) {

        $error = "Please select a start date.";
    } elseif (empty($end_date)) {

        $error = "Please select an end date.";
    } elseif (empty($training_center)) {

        $error = "Please enter the training center.";
    } elseif ($end_date < $start_date) {

        $error = "End date cannot be earlier than the start date.";
    } elseif (!in_array(
        $status,
        ["Ongoing", "Completed", "Cancelled"],
        true
    )) {

        $error = "Invalid allocation status.";
    }


    /*
    |--------------------------------------------------------------------------
    | CONTINUE IF VALID
    |--------------------------------------------------------------------------
    */

    if (empty($error)) {


        /*
        |--------------------------------------------------------------------------
        | GET SCHOLAR INFORMATION
        |--------------------------------------------------------------------------
        */

        $scholarName = "Unknown Scholar";

        $scholarStmt = $conn->prepare("
            SELECT
                firstname,
                middlename,
                lastname
            FROM scholars
            WHERE id = ?
            LIMIT 1
        ");


        if ($scholarStmt) {

            $scholarStmt->bind_param(
                "i",
                $scholar_id
            );

            $scholarStmt->execute();

            $scholarStmt->bind_result(
                $firstName,
                $middleName,
                $lastName
            );


            if ($scholarStmt->fetch()) {

                $scholarName = trim(
                    $firstName . " " .
                        $middleName . " " .
                        $lastName
                );
            }


            $scholarStmt->close();
        }


        /*
        |--------------------------------------------------------------------------
        | GET PROGRAM INFORMATION
        |--------------------------------------------------------------------------
        */

        $programName = "Training Program";

        $programStmt = $conn->prepare("
            SELECT
                program_code,
                qualification
            FROM programs
            WHERE id = ?
            LIMIT 1
        ");


        if ($programStmt) {

            $programStmt->bind_param(
                "i",
                $program_id
            );

            $programStmt->execute();

            $programStmt->bind_result(
                $programCode,
                $qualification
            );


            if ($programStmt->fetch()) {

                $programName =
                    $programCode .
                    " - " .
                    $qualification;
            }


            $programStmt->close();
        }


        /*
        |--------------------------------------------------------------------------
        | INSERT ALLOCATION
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            INSERT INTO allocations
            (
                scholar_id,
                program_id,
                start_date,
                end_date,
                training_center,
                status,
                remarks
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");


        if (!$stmt) {

            $error =
                "Database error: " .
                $conn->error;
        } else {


            /*
            |--------------------------------------------------------------------------
            | BIND PARAMETERS
            |--------------------------------------------------------------------------
            */

            $stmt->bind_param(
                "iisssss",
                $scholar_id,
                $program_id,
                $start_date,
                $end_date,
                $training_center,
                $status,
                $remarks
            );


            /*
            |--------------------------------------------------------------------------
            | SAVE ALLOCATION
            |--------------------------------------------------------------------------
            */

            if ($stmt->execute()) {


                /*
                |--------------------------------------------------------------------------
                | CREATE NOTIFICATION
                |--------------------------------------------------------------------------
                */

                createNotification(
                    $conn,
                    "New Scholarship Allocation",
                    $scholarName .
                        " has been allocated to " .
                        $programName . ".",
                    "bi-mortarboard-fill",
                    "primary"
                );


                $stmt->close();


                /*
                |--------------------------------------------------------------------------
                | REDIRECT
                |--------------------------------------------------------------------------
                */

                header(
                    "Location: index.php?success=1"
                );

                exit();
            } else {

                $error =
                    "Failed to save allocation: " .
                    $stmt->error;

                $stmt->close();
            }
        }
    }
}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

include "../includes/header.php";


/*
|--------------------------------------------------------------------------
| SIDEBAR
|--------------------------------------------------------------------------
*/

include "../includes/sidebar.php";

?>


<div class="content">

    <!-- NAVBAR -->

    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <!-- CARD -->

        <div class="card shadow">


            <!-- CARD HEADER -->

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    <i class="bi bi-mortarboard-fill me-2"></i>

                    Add Scholarship Allocation

                </h4>

            </div>


            <!-- CARD BODY -->

            <div class="card-body">


                <!-- ERROR MESSAGE -->

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        <?= htmlspecialchars($error) ?>

                    </div>

                <?php endif; ?>


                <!-- FORM -->

                <form method="POST">


                    <div class="row">


                        <!-- SCHOLAR -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                Scholar

                            </label>


                            <select
                                name="scholar_id"
                                class="form-select"
                                required>

                                <option value="">

                                    Select Scholar

                                </option>


                                <?php if ($scholars): ?>

                                    <?php while (
                                        $row = $scholars->fetch_assoc()
                                    ): ?>

                                        <option
                                            value="<?= (int) $row["id"] ?>"
                                            <?= (
                                                isset($_POST["scholar_id"]) &&
                                                $_POST["scholar_id"] == $row["id"]
                                            )
                                                ? "selected"
                                                : ""
                                            ?>>

                                            <?= htmlspecialchars(
                                                $row["scholar_no"] .
                                                    " - " .
                                                    $row["firstname"] .
                                                    " " .
                                                    $row["lastname"]
                                            ) ?>

                                        </option>

                                    <?php endwhile; ?>

                                <?php endif; ?>

                            </select>

                        </div>


                        <!-- TRAINING PROGRAM -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                Training Program

                            </label>


                            <select
                                name="program_id"
                                class="form-select"
                                required>

                                <option value="">

                                    Select Training Program

                                </option>


                                <?php if ($programs): ?>

                                    <?php while (
                                        $row = $programs->fetch_assoc()
                                    ): ?>

                                        <option
                                            value="<?= (int) $row["id"] ?>"
                                            <?= (
                                                isset($_POST["program_id"]) &&
                                                $_POST["program_id"] == $row["id"]
                                            )
                                                ? "selected"
                                                : ""
                                            ?>>

                                            <?= htmlspecialchars(
                                                $row["program_code"] .
                                                    " - " .
                                                    $row["qualification"]
                                            ) ?>

                                        </option>

                                    <?php endwhile; ?>

                                <?php endif; ?>

                            </select>

                        </div>


                        <!-- START DATE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                Start Date

                            </label>


                            <input
                                type="date"
                                name="start_date"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $_POST["start_date"] ?? ""
                                        ) ?>"
                                required>

                        </div>


                        <!-- END DATE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                End Date

                            </label>


                            <input
                                type="date"
                                name="end_date"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $_POST["end_date"] ?? ""
                                        ) ?>"
                                required>

                        </div>


                        <!-- TRAINING CENTER -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                Training Center

                            </label>


                            <input
                                type="text"
                                name="training_center"
                                class="form-control"
                                placeholder="Example: TESDA PTC Labo"
                                value="<?= htmlspecialchars(
                                            $_POST["training_center"] ?? ""
                                        ) ?>"
                                required>

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">

                                Status

                            </label>


                            <select
                                name="status"
                                class="form-select"
                                required>


                                <option
                                    value="Ongoing"
                                    <?= (
                                        ($_POST["status"] ?? "Ongoing")
                                        === "Ongoing"
                                    )
                                        ? "selected"
                                        : ""
                                    ?>>

                                    Ongoing

                                </option>


                                <option
                                    value="Completed"
                                    <?= (
                                        ($_POST["status"] ?? "")
                                        === "Completed"
                                    )
                                        ? "selected"
                                        : ""
                                    ?>>

                                    Completed

                                </option>


                                <option
                                    value="Cancelled"
                                    <?= (
                                        ($_POST["status"] ?? "")
                                        === "Cancelled"
                                    )
                                        ? "selected"
                                        : ""
                                    ?>>

                                    Cancelled

                                </option>

                            </select>

                        </div>


                        <!-- REMARKS -->

                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-semibold">

                                Remarks

                            </label>


                            <textarea
                                name="remarks"
                                class="form-control"
                                rows="4"
                                placeholder="Enter remarks..."><?= htmlspecialchars(
                                                                    $_POST["remarks"] ?? ""
                                                                ) ?></textarea>

                        </div>


                    </div>


                    <!-- BUTTONS -->

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle me-1"></i>

                        Save Allocation

                    </button>


                    <a
                        href="index.php"
                        class="btn btn-secondary">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>


                </form>


            </div>

        </div>


    </div>

</div>


<?php include "../includes/footer.php"; ?>