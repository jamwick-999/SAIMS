<?php

session_start();


// ======================================================
// CHECK LOGIN
// ======================================================

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}


// ======================================================
// DATABASE
// ======================================================

require_once "../config/database.php";


// ======================================================
// NOTIFICATION FUNCTIONS
// ======================================================

require_once "../includes/notifications.php";


// ======================================================
// GET PROGRAM ID
// ======================================================

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


// ======================================================
// GET EXISTING PROGRAM
// ======================================================

$stmt = $conn->prepare("
    SELECT *
    FROM programs
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();


// ======================================================
// CHECK PROGRAM
// ======================================================

if ($result->num_rows === 0) {
    $stmt->close();
    die("Program not found.");
}

$program = $result->fetch_assoc();

$stmt->close();


// ======================================================
// FORM VARIABLES
// ======================================================

$error = "";

$program_code = $program["program_code"];
$qualification = $program["qualification"];
$duration = $program["duration"];
$scholarship_type = $program["scholarship_type"];


// ======================================================
// UPDATE PROGRAM
// ======================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // ==================================================
    // GET FORM DATA
    // ==================================================

    $program_code = trim(
        $_POST["program_code"] ?? ""
    );

    $qualification = trim(
        $_POST["qualification"] ?? ""
    );

    $duration = trim(
        $_POST["duration"] ?? ""
    );

    $scholarship_type = trim(
        $_POST["scholarship_type"] ?? ""
    );


    // ==================================================
    // VALIDATION
    // ==================================================

    if (
        empty($program_code) ||
        empty($qualification) ||
        empty($duration) ||
        empty($scholarship_type)
    ) {

        $error = "Please complete all required fields.";
    } elseif (
        !in_array(
            $scholarship_type,
            ["TWSP", "STEP", "PESFA", "UAQTEA"],
            true
        )
    ) {

        $error = "Invalid scholarship type.";
    } else {


        // ==================================================
        // CHECK DUPLICATE PROGRAM CODE
        // ==================================================

        $check = $conn->prepare("
            SELECT id
            FROM programs
            WHERE program_code = ?
            AND id != ?
            LIMIT 1
        ");

        if (!$check) {

            $error =
                "Failed to check program code.";
        } else {

            $check->bind_param(
                "si",
                $program_code,
                $id
            );

            $check->execute();

            $check->store_result();


            if ($check->num_rows > 0) {

                $error =
                    "Program Code already exists.";

                $check->close();
            } else {

                $check->close();


                // ==================================================
                // UPDATE PROGRAM
                // ==================================================

                $update = $conn->prepare("
                    UPDATE programs
                    SET
                        program_code = ?,
                        qualification = ?,
                        duration = ?,
                        scholarship_type = ?
                    WHERE id = ?
                ");

                if (!$update) {

                    $error =
                        "Failed to prepare update query.";
                } else {

                    $update->bind_param(
                        "ssssi",
                        $program_code,
                        $qualification,
                        $duration,
                        $scholarship_type,
                        $id
                    );


                    // ==================================================
                    // EXECUTE UPDATE
                    // ==================================================

                    if ($update->execute()) {


                        // ==================================================
                        // CLOSE UPDATE
                        // ==================================================

                        $update->close();


                        // ==================================================
                        // CREATE NOTIFICATION
                        // ==================================================

                        $message =
                            "Training program " .
                            $program_code .
                            " - " .
                            $qualification .
                            " has been updated. " .
                            "Scholarship Type: " .
                            $scholarship_type .
                            ".";


                        createNotification(
                            $conn,
                            "Training Program Updated",
                            $message,
                            "bi-pencil-square",
                            "warning"
                        );


                        // ==================================================
                        // REDIRECT
                        // ==================================================

                        header(
                            "Location: index.php?updated=1"
                        );

                        exit();
                    } else {


                        // ==================================================
                        // UPDATE FAILED
                        // ==================================================

                        $error =
                            "Failed to update program. " .
                            $update->error;

                        $update->close();
                    }
                }
            }
        }
    }
}


// ======================================================
// HEADER
// ======================================================

include "../includes/header.php";

include "../includes/sidebar.php";

?>


<!-- ======================================================
     CONTENT
======================================================= -->

<div class="content">


    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <!-- ==================================================
             PAGE HEADER
        =================================================== -->

        <div
            class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="fw-bold mb-1">

                    <i class="bi bi-pencil-square me-2"></i>

                    Edit Training Program

                </h3>

                <p class="text-muted mb-0">

                    Update training program information.

                </p>

            </div>


            <a
                href="index.php"
                class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Back

            </a>

        </div>


        <!-- ==================================================
             ERROR MESSAGE
        =================================================== -->

        <?php if (!empty($error)): ?>

            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert">

                <i
                    class="bi bi-exclamation-triangle-fill me-2">
                </i>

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


        <!-- ==================================================
             FORM CARD
        =================================================== -->

        <div class="card shadow">


            <div class="card-header bg-warning">

                <h4 class="mb-0">

                    <i class="bi bi-pencil-square me-2"></i>

                    Edit Training Program

                </h4>

            </div>


            <div class="card-body">


                <form method="POST">


                    <div class="row">


                        <!-- ==================================================
                             PROGRAM CODE
                        =================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Program Code

                            </label>


                            <input
                                type="text"
                                name="program_code"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $program_code,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>"
                                required>

                        </div>


                        <!-- ==================================================
                             QUALIFICATION
                        =================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Qualification

                            </label>


                            <input
                                type="text"
                                name="qualification"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $qualification,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>"
                                required>

                        </div>


                        <!-- ==================================================
                             DURATION
                        =================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Duration

                            </label>


                            <input
                                type="text"
                                name="duration"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $duration,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>"
                                placeholder="Example: 3 Months"
                                required>

                        </div>


                        <!-- ==================================================
                             SCHOLARSHIP TYPE
                        =================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Scholarship Type

                            </label>


                            <select
                                name="scholarship_type"
                                class="form-select"
                                required>


                                <option
                                    value="TWSP"
                                    <?= $scholarship_type === "TWSP"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    TWSP

                                </option>


                                <option
                                    value="STEP"
                                    <?= $scholarship_type === "STEP"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    STEP

                                </option>


                                <option
                                    value="PESFA"
                                    <?= $scholarship_type === "PESFA"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    PESFA

                                </option>


                                <option
                                    value="UAQTEA"
                                    <?= $scholarship_type === "UAQTEA"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    UAQTEA

                                </option>


                            </select>

                        </div>


                    </div>


                    <!-- ==================================================
                         BUTTONS
                    =================================================== -->

                    <div class="mt-3">


                        <button
                            type="submit"
                            class="btn btn-warning">

                            <i class="bi bi-save me-1"></i>

                            Update Program

                        </button>


                        <a
                            href="index.php"
                            class="btn btn-secondary">

                            Cancel

                        </a>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


<?php include "../includes/footer.php"; ?>