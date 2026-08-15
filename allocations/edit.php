<?php

declare(strict_types=1);

session_start();

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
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
|
| Make sure this file exists:
| includes/notification_functions.php
|
*/

$notificationFunctions = "../includes/notification_functions.php";

if (file_exists($notificationFunctions)) {
    require_once $notificationFunctions;
}


/*
|--------------------------------------------------------------------------
| GET ALLOCATION ID
|--------------------------------------------------------------------------
*/

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| DEFAULT VARIABLES
|--------------------------------------------------------------------------
*/

$error = "";

$scholar_id = 0;
$program_id = 0;
$start_date = "";
$end_date = "";
$training_center = "";
$status = "Ongoing";
$remarks = "";


/*
|--------------------------------------------------------------------------
| GET EXISTING ALLOCATION
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        scholar_id,
        program_id,
        start_date,
        end_date,
        training_center,
        status,
        remarks
    FROM allocations
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error.");
}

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
    exit;
}


/*
|--------------------------------------------------------------------------
| LOAD FORM VALUES
|--------------------------------------------------------------------------
*/

$scholar_id = (int) $allocation["scholar_id"];
$program_id = (int) $allocation["program_id"];
$start_date = $allocation["start_date"] ?? "";
$end_date = $allocation["end_date"] ?? "";
$training_center = $allocation["training_center"] ?? "";
$status = $allocation["status"] ?? "Ongoing";
$remarks = $allocation["remarks"] ?? "";


/*
|--------------------------------------------------------------------------
| UPDATE ALLOCATION
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
    |--------------------------------------------------------------------------
    | GET POST DATA
    |--------------------------------------------------------------------------
    */

    $scholar_id = filter_input(
        INPUT_POST,
        "scholar_id",
        FILTER_VALIDATE_INT
    );

    $program_id = filter_input(
        INPUT_POST,
        "program_id",
        FILTER_VALIDATE_INT
    );

    $start_date = trim($_POST["start_date"] ?? "");
    $end_date = trim($_POST["end_date"] ?? "");
    $training_center = trim($_POST["training_center"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $remarks = trim($_POST["remarks"] ?? "");


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        !$scholar_id ||
        !$program_id ||
        $start_date === "" ||
        $end_date === "" ||
        $training_center === "" ||
        $status === ""
    ) {

        $error = "Please complete all required fields.";
    } elseif ($end_date < $start_date) {

        $error = "End date cannot be earlier than the start date.";
    } elseif (
        !in_array(
            $status,
            ["Ongoing", "Completed", "Cancelled"],
            true
        )
    ) {

        $error = "Invalid allocation status.";
    } else {

        /*
        |--------------------------------------------------------------------------
        | VERIFY SCHOLAR
        |--------------------------------------------------------------------------
        */

        $scholarStmt = $conn->prepare("
            SELECT
                id,
                scholar_no,
                firstname,
                middlename,
                lastname
            FROM scholars
            WHERE id = ?
            LIMIT 1
        ");

        if (!$scholarStmt) {
            $error = "Unable to verify the selected scholar.";
        } else {

            $scholarStmt->bind_param(
                "i",
                $scholar_id
            );

            $scholarStmt->execute();

            $scholarResult = $scholarStmt->get_result();
            $scholar = $scholarResult->fetch_assoc();

            $scholarStmt->close();


            /*
            |--------------------------------------------------------------------------
            | VERIFY PROGRAM
            |--------------------------------------------------------------------------
            */

            if (!$scholar) {

                $error = "Selected scholar does not exist.";
            } else {

                $programStmt = $conn->prepare("
                    SELECT
                        id,
                        program_code,
                        qualification,
                        scholarship_type
                    FROM programs
                    WHERE id = ?
                    LIMIT 1
                ");

                if (!$programStmt) {

                    $error = "Unable to verify the selected program.";
                } else {

                    $programStmt->bind_param(
                        "i",
                        $program_id
                    );

                    $programStmt->execute();

                    $programResult = $programStmt->get_result();
                    $program = $programResult->fetch_assoc();

                    $programStmt->close();


                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE DATABASE
                    |--------------------------------------------------------------------------
                    */

                    if (!$program) {

                        $error = "Selected training program does not exist.";
                    } else {

                        $updateStmt = $conn->prepare("
                            UPDATE allocations
                            SET
                                scholar_id = ?,
                                program_id = ?,
                                start_date = ?,
                                end_date = ?,
                                training_center = ?,
                                status = ?,
                                remarks = ?
                            WHERE id = ?
                        ");

                        if (!$updateStmt) {

                            $error = "Unable to prepare the update.";
                        } else {

                            $updateStmt->bind_param(
                                "iisssssi",
                                $scholar_id,
                                $program_id,
                                $start_date,
                                $end_date,
                                $training_center,
                                $status,
                                $remarks,
                                $id
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | EXECUTE UPDATE
                            |--------------------------------------------------------------------------
                            */

                            if ($updateStmt->execute()) {

                                $updateStmt->close();


                                /*
                                |--------------------------------------------------------------------------
                                | CREATE NOTIFICATION
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    function_exists("createNotification")
                                ) {

                                    $scholarName =
                                        trim(
                                            ($scholar["firstname"] ?? "") .
                                                " " .
                                                ($scholar["middlename"] ?? "") .
                                                " " .
                                                ($scholar["lastname"] ?? "")
                                        );


                                    $message =
                                        $scholarName .
                                        " - " .
                                        ($program["program_code"] ?? "Program") .
                                        " allocation has been updated. " .
                                        "Status: " .
                                        $status .
                                        ".";


                                    createNotification(
                                        $conn,
                                        "Allocation Updated",
                                        $message,
                                        "bi-pencil-square",
                                        "warning"
                                    );
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | REDIRECT AFTER SUCCESS
                                |--------------------------------------------------------------------------
                                */

                                header(
                                    "Location: view.php?id=" .
                                        $id .
                                        "&updated=1"
                                );

                                exit;
                            } else {

                                $error =
                                    "Failed to update allocation. Please try again.";

                                $updateStmt->close();
                            }
                        }
                    }
                }
            }
        }
    }
}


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
        qualification,
        scholarship_type
    FROM programs
    ORDER BY program_code ASC
");


/*
|--------------------------------------------------------------------------
| PAGE LAYOUT
|--------------------------------------------------------------------------
*/

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

?>

<div class="container-fluid mt-4">

    <!-- ==========================================================
         PAGE HEADER
    =========================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Allocation
            </h3>

            <p class="text-muted mb-0">
                Update scholarship allocation information.
            </p>

        </div>

        <a
            href="view.php?id=<?= (int) $id ?>"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    <!-- ==========================================================
         ERROR MESSAGE
    =========================================================== -->

    <?php if ($error !== ""): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                "UTF-8"
            ) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- ==========================================================
         ALLOCATION FORM
    =========================================================== -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-warning text-dark">

            <h5 class="mb-0">

                <i class="bi bi-clipboard-check me-2"></i>

                Allocation Information

            </h5>

        </div>


        <div class="card-body">

            <form method="POST">

                <div class="row">


                    <!-- ==================================================
                         SCHOLAR
                    =================================================== -->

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
                                    $scholarRow =
                                    $scholars->fetch_assoc()
                                ): ?>

                                    <?php

                                    $fullName =
                                        trim(
                                            $scholarRow["lastname"] .
                                                ", " .
                                                $scholarRow["firstname"] .
                                                (
                                                    !empty($scholarRow["middlename"])
                                                    ? " " .
                                                    $scholarRow["middlename"]
                                                    : ""
                                                )
                                        );

                                    ?>

                                    <option
                                        value="<?= (int) $scholarRow["id"] ?>"
                                        <?= (
                                            (int) $scholarRow["id"] ===
                                            (int) $scholar_id
                                        )
                                            ? "selected"
                                            : ""
                                        ?>>

                                        <?= htmlspecialchars(
                                            $fullName,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>

                                        -

                                        <?= htmlspecialchars(
                                            $scholarRow["scholar_no"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>

                                    </option>

                                <?php endwhile; ?>

                            <?php endif; ?>

                        </select>

                    </div>


                    <!-- ==================================================
                         PROGRAM
                    =================================================== -->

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
                                    $programRow =
                                    $programs->fetch_assoc()
                                ): ?>

                                    <option
                                        value="<?= (int) $programRow["id"] ?>"
                                        <?= (
                                            (int) $programRow["id"] ===
                                            (int) $program_id
                                        )
                                            ? "selected"
                                            : ""
                                        ?>>

                                        <?= htmlspecialchars(
                                            $programRow["program_code"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>

                                        -

                                        <?= htmlspecialchars(
                                            $programRow["qualification"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>

                                    </option>

                                <?php endwhile; ?>

                            <?php endif; ?>

                        </select>

                    </div>


                    <!-- ==================================================
                         START DATE
                    =================================================== -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $start_date,
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>"
                            required>

                    </div>


                    <!-- ==================================================
                         END DATE
                    =================================================== -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            End Date
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $end_date,
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>"
                            required>

                    </div>


                    <!-- ==================================================
                         TRAINING CENTER
                    =================================================== -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Training Center
                        </label>

                        <input
                            type="text"
                            name="training_center"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $training_center,
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>"
                            placeholder="Example: TESDA PTC Labo"
                            required>

                    </div>


                    <!-- ==================================================
                         STATUS
                    =================================================== -->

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
                                <?= $status === "Ongoing"
                                    ? "selected"
                                    : ""
                                ?>>

                                Ongoing

                            </option>

                            <option
                                value="Completed"
                                <?= $status === "Completed"
                                    ? "selected"
                                    : ""
                                ?>>

                                Completed

                            </option>

                            <option
                                value="Cancelled"
                                <?= $status === "Cancelled"
                                    ? "selected"
                                    : ""
                                ?>>

                                Cancelled

                            </option>

                        </select>

                    </div>


                    <!-- ==================================================
                         REMARKS
                    =================================================== -->

                    <div class="col-12 mb-3">

                        <label class="form-label fw-semibold">
                            Remarks
                        </label>

                        <textarea
                            name="remarks"
                            class="form-control"
                            rows="4"
                            placeholder="Enter remarks..."><?= htmlspecialchars(
                                                                $remarks,
                                                                ENT_QUOTES,
                                                                "UTF-8"
                                                            ) ?></textarea>

                    </div>

                </div>


                <!-- ==================================================
                     BUTTONS
                =================================================== -->

                <div class="d-flex gap-2 mt-3">

                    <button
                        type="submit"
                        class="btn btn-warning">

                        <i class="bi bi-save me-1"></i>

                        Update Allocation

                    </button>

                    <a
                        href="view.php?id=<?= (int) $id ?>"
                        class="btn btn-secondary">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>