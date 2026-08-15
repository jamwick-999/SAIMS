<?php

session_start();


// ==========================================
// CHECK LOGIN
// ==========================================

if (!isset($_SESSION["user_id"])) {

    header("Location: ../auth/login.php");
    exit();
}


// ==========================================
// DATABASE
// ==========================================

require_once "../config/database.php";


// ==========================================
// NOTIFICATION FUNCTIONS
// ==========================================

require_once "../includes/notifications.php";


$error = "";


// ==========================================
// ADD TRAINING PROGRAM
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // --------------------------------------
    // GET FORM DATA
    // --------------------------------------

    $program_code = trim($_POST["program_code"]);
    $qualification = trim($_POST["qualification"]);
    $duration = trim($_POST["duration"]);
    $scholarship_type = trim($_POST["scholarship_type"]);


    // --------------------------------------
    // CHECK DUPLICATE PROGRAM CODE
    // --------------------------------------

    $check = $conn->prepare(
        "SELECT id FROM programs WHERE program_code = ?"
    );


    $check->bind_param(
        "s",
        $program_code
    );


    $check->execute();

    $check->store_result();


    if ($check->num_rows > 0) {

        $error = "Program Code already exists.";

        $check->close();
    } else {


        $check->close();


        // --------------------------------------
        // INSERT PROGRAM
        // --------------------------------------

        $stmt = $conn->prepare("
            INSERT INTO programs
            (
                program_code,
                qualification,
                duration,
                scholarship_type
            )
            VALUES (?, ?, ?, ?)
        ");


        if (!$stmt) {

            $error = "Database error: " . $conn->error;
        } else {


            $stmt->bind_param(
                "ssss",
                $program_code,
                $qualification,
                $duration,
                $scholarship_type
            );


            // --------------------------------------
            // SAVE PROGRAM
            // --------------------------------------

            if ($stmt->execute()) {


                // ==================================
                // CREATE NOTIFICATION
                // ==================================

                createNotification(
                    $conn,
                    "New Training Program Added",
                    $program_code .
                        " has been added to the training programs.",
                    "bi-book-fill",
                    "primary"
                );


                $stmt->close();


                // --------------------------------------
                // REDIRECT
                // --------------------------------------

                header("Location: index.php?success=1");
                exit();
            } else {


                $error = "Failed to save program: "
                    . $stmt->error;


                $stmt->close();
            }
        }
    }
}


// ==========================================
// HEADER / SIDEBAR
// ==========================================

include "../includes/header.php";

include "../includes/sidebar.php";

?>


<div class="content">


    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <div class="card shadow">


            <!-- ==================================
                 HEADER
            =================================== -->

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    <i class="bi bi-book me-1"></i>

                    Add Training Program

                </h4>

            </div>


            <!-- ==================================
                 BODY
            =================================== -->

            <div class="card-body">


                <!-- ERROR -->

                <?php if ($error): ?>

                    <div class="alert alert-danger">

                        <?= htmlspecialchars($error) ?>

                    </div>

                <?php endif; ?>


                <!-- ==================================
                     FORM
                =================================== -->

                <form method="POST">


                    <div class="row">


                        <!-- PROGRAM CODE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Program Code
                            </label>

                            <input
                                type="text"
                                name="program_code"
                                class="form-control"
                                placeholder="Example: SMAW NC II"
                                required>

                        </div>


                        <!-- QUALIFICATION -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Qualification
                            </label>

                            <input
                                type="text"
                                name="qualification"
                                class="form-control"
                                placeholder="Shielded Metal Arc Welding NC II"
                                required>

                        </div>


                        <!-- DURATION -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Duration
                            </label>

                            <input
                                type="text"
                                name="duration"
                                class="form-control"
                                placeholder="30 Days"
                                required>

                        </div>


                        <!-- SCHOLARSHIP TYPE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Scholarship Type
                            </label>

                            <select
                                name="scholarship_type"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Scholarship
                                </option>

                                <option value="TWSP">
                                    TWSP
                                </option>

                                <option value="STEP">
                                    STEP
                                </option>

                                <option value="PESFA">
                                    PESFA
                                </option>

                                <option value="UAQTEA">
                                    UAQTEA
                                </option>

                            </select>

                        </div>


                    </div>


                    <!-- ==================================
                         BUTTONS
                    =================================== -->

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle me-1"></i>

                        Save Program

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
