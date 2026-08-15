<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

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

require_once "../includes/notification_functions.php";

// ======================================================
// CHECK SCHOLAR ID
// ======================================================

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("No scholar selected.");
}

$id = (int) $_GET["id"];

if ($id <= 0) {
    die("Invalid scholar ID.");
}


// ======================================================
// GET SCHOLAR INFORMATION
// ======================================================

$stmt = $conn->prepare("
    SELECT *
    FROM scholars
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
// CHECK IF SCHOLAR EXISTS
// ======================================================

if ($result->num_rows === 0) {
    $stmt->close();
    die("Scholar not found.");
}

$scholar = $result->fetch_assoc();

$stmt->close();


// ======================================================
// FORM VARIABLES
// ======================================================

$error = "";

$firstname =
    $scholar["firstname"] ?? "";

$lastname =
    $scholar["lastname"] ?? "";

$middlename =
    $scholar["middlename"] ?? "";

$qualification =
    $scholar["qualification"] ?? "";

$scholarship_program =
    $scholar["scholarship_program"] ?? "";

$status =
    $scholar["status"] ?? "Active";


// ======================================================
// UPDATE SCHOLAR
// ======================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // ==================================================
    // GET FORM DATA
    // ==================================================

    $firstname = trim(
        $_POST["firstname"] ?? ""
    );

    $lastname = trim(
        $_POST["lastname"] ?? ""
    );

    $middlename = trim(
        $_POST["middlename"] ?? ""
    );

    $qualification = trim(
        $_POST["qualification"] ?? ""
    );

    $scholarship_program = trim(
        $_POST["scholarship_program"] ?? ""
    );

    $status = trim(
        $_POST["status"] ?? "Active"
    );


    // ==================================================
    // VALIDATION
    // ==================================================

    if (
        empty($firstname) ||
        empty($lastname)
    ) {

        $error =
            "First name and last name are required.";
    } elseif (
        !in_array(
            $status,
            ["Active", "Completed", "Dropped"],
            true
        )
    ) {

        $error =
            "Invalid scholar status.";
    } else {


        // ==================================================
        // UPDATE DATABASE
        // ==================================================

        $update = $conn->prepare("
            UPDATE scholars
            SET
                firstname = ?,
                lastname = ?,
                middlename = ?,
                qualification = ?,
                scholarship_program = ?,
                status = ?
            WHERE id = ?
        ");

        if (!$update) {

            $error =
                "Failed to prepare update query.";
        } else {


            $update->bind_param(
                "ssssssi",
                $firstname,
                $lastname,
                $middlename,
                $qualification,
                $scholarship_program,
                $status,
                $id
            );


            // ==================================================
            // EXECUTE UPDATE
            // ==================================================

            if ($update->execute()) {


                // ==================================================
                // CLOSE UPDATE STATEMENT
                // ==================================================

                $update->close();


                // ==================================================
                // SCHOLAR NAME
                // ==================================================

                $scholarName =
                    trim(
                        $firstname .
                            " " .
                            $middlename .
                            " " .
                            $lastname
                    );


                // ==================================================
                // CREATE NOTIFICATION
                // ==================================================

                $message =
                    "Scholar " .
                    $scholarName .
                    " has been updated. " .
                    "Status: " .
                    $status .
                    ".";


                createNotification(
                    $conn,
                    "Scholar Updated",
                    $message,
                    "bi-person-check-fill",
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
                    "Unable to update scholar. " .
                    $update->error;

                $update->close();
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

                    Edit Scholar

                </h3>

                <p class="text-muted mb-0">

                    Update scholar information.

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


            <div class="card-header bg-warning text-dark">

                <h4 class="mb-0">

                    <i class="bi bi-person-pencil me-2"></i>

                    Edit Scholar

                </h4>

            </div>


            <div class="card-body">


                <form method="POST">


                    <div class="row">


                        <!-- ==================================================
                             FIRST NAME
                        =================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                class="form-label fw-semibold">

                                First Name

                            </label>


                            <input
                                type="text"
                                name="firstname"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $firstname,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>"
                                required>

                        </div>


                        <!-- ==================================================
                             LAST NAME
                        =================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Last Name

                            </label>


                            <input
                                type="text"
                                name="lastname"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $lastname,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>"
                                required>

                        </div>


                        <!-- ==================================================
                             MIDDLE NAME
                        =================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Middle Name

                            </label>


                            <input
                                type="text"
                                name="middlename"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $middlename,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>">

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
                                        ) ?>">

                        </div>


                        <!-- ==================================================
                             SCHOLARSHIP PROGRAM
                        =================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Scholarship Program

                            </label>


                            <input
                                type="text"
                                name="scholarship_program"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                            $scholarship_program,
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>">

                        </div>


                        <!-- ==================================================
                             STATUS
                        =================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                class="form-label fw-semibold">

                                Status

                            </label>


                            <select
                                name="status"
                                class="form-select">


                                <option
                                    value="Active"
                                    <?= $status === "Active"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    Active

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
                                    value="Dropped"
                                    <?= $status === "Dropped"
                                        ? "selected"
                                        : ""
                                    ?>>

                                    Dropped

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

                            <i class="bi bi-check-circle me-1"></i>

                            Update Scholar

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