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


// ==========================================
// ADD SCHOLAR
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // --------------------------------------
    // GET FORM DATA
    // --------------------------------------

    $scholar_no = trim($_POST["scholar_no"]);
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $middlename = trim($_POST["middlename"]);

    $sex = $_POST["sex"] ?? "";

    $birthdate = $_POST["birthdate"] ?? "";

    $contact_no = trim($_POST["contact_no"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);

    $qualification = trim($_POST["qualification"]);

    $scholarship_program =
        trim($_POST["scholarship_program"]);


    // --------------------------------------
    // INSERT SCHOLAR
    // --------------------------------------

    $sql = "
        INSERT INTO scholars
        (
            scholar_no,
            firstname,
            lastname,
            middlename,
            sex,
            birthdate,
            contact_no,
            email,
            address,
            qualification,
            scholarship_program
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";


    $stmt = $conn->prepare($sql);


    // --------------------------------------
    // CHECK PREPARE
    // --------------------------------------

    if (!$stmt) {

        $error = "Database error: " . $conn->error;
    } else {


        $stmt->bind_param(
            "sssssssssss",
            $scholar_no,
            $firstname,
            $lastname,
            $middlename,
            $sex,
            $birthdate,
            $contact_no,
            $email,
            $address,
            $qualification,
            $scholarship_program
        );


        // --------------------------------------
        // EXECUTE
        // --------------------------------------

        if ($stmt->execute()) {


            // ==================================
            // CREATE NOTIFICATION
            // ==================================

            $fullName =
                $firstname . " " . $lastname;


            createNotification(
                $conn,
                "New Scholar Added",
                $fullName .
                    " has been added to the scholarship records.",
                "bi-person-plus-fill",
                "success"
            );


            // ==================================
            // CLOSE STATEMENT
            // ==================================

            $stmt->close();


            // ==================================
            // REDIRECT
            // ==================================

            header("Location: index.php?success=1");
            exit();
        } else {


            $error = "Unable to save scholar: " . $stmt->error;

            $stmt->close();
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


            <!-- ===============================
                 HEADER
            ================================ -->

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    Add New Scholar
                </h4>

            </div>


            <!-- ===============================
                 BODY
            ================================ -->

            <div class="card-body">


                <!-- ERROR MESSAGE -->

                <?php if (isset($error)): ?>

                    <div class="alert alert-danger">

                        <?= htmlspecialchars($error) ?>

                    </div>

                <?php endif; ?>


                <!-- ===============================
                     FORM
                ================================ -->

                <form method="POST">


                    <div class="row">


                        <!-- SCHOLAR NUMBER -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Scholar No.
                            </label>

                            <input
                                type="text"
                                name="scholar_no"
                                class="form-control"
                                required>

                        </div>


                        <!-- FIRST NAME -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                First Name
                            </label>

                            <input
                                type="text"
                                name="firstname"
                                class="form-control"
                                required>

                        </div>


                        <!-- LAST NAME -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Last Name
                            </label>

                            <input
                                type="text"
                                name="lastname"
                                class="form-control"
                                required>

                        </div>


                        <!-- MIDDLE NAME -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Middle Name
                            </label>

                            <input
                                type="text"
                                name="middlename"
                                class="form-control">

                        </div>


                        <!-- SEX -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Sex
                            </label>

                            <select
                                name="sex"
                                class="form-select">

                                <option value="Male">
                                    Male
                                </option>

                                <option value="Female">
                                    Female
                                </option>

                            </select>

                        </div>


                        <!-- BIRTHDATE -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Birthdate
                            </label>

                            <input
                                type="date"
                                name="birthdate"
                                class="form-control">

                        </div>


                        <!-- CONTACT -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Contact Number
                            </label>

                            <input
                                type="text"
                                name="contact_no"
                                class="form-control">

                        </div>


                        <!-- EMAIL -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control">

                        </div>


                        <!-- ADDRESS -->

                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"></textarea>

                        </div>


                        <!-- QUALIFICATION -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Qualification
                            </label>

                            <input
                                type="text"
                                name="qualification"
                                class="form-control">

                        </div>


                        <!-- SCHOLARSHIP PROGRAM -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Scholarship Program
                            </label>

                            <input
                                type="text"
                                name="scholarship_program"
                                class="form-control">

                        </div>


                    </div>


                    <!-- ===============================
                         BUTTONS
                    ================================ -->

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>

                        Save Scholar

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
