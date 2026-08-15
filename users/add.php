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
// ADD USER
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // --------------------------------------
    // GET FORM DATA
    // --------------------------------------

    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);

    $password = password_hash(
        $_POST["password"],
        PASSWORD_DEFAULT
    );

    $role = $_POST["role"];
    $status = $_POST["status"];


    // --------------------------------------
    // CHECK DUPLICATE USERNAME
    // --------------------------------------

    $check = $conn->prepare(
        "SELECT id FROM users WHERE username = ?"
    );


    $check->bind_param(
        "s",
        $username
    );


    $check->execute();

    $check->store_result();


    if ($check->num_rows > 0) {


        $error = "Username already exists.";

        $check->close();
    } else {


        $check->close();


        // --------------------------------------
        // INSERT USER
        // --------------------------------------

        $stmt = $conn->prepare("
            INSERT INTO users
            (
                fullname,
                username,
                email,
                password,
                role,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");


        if (!$stmt) {

            $error = "Database error: " . $conn->error;
        } else {


            $stmt->bind_param(
                "ssssss",
                $fullname,
                $username,
                $email,
                $password,
                $role,
                $status
            );


            // --------------------------------------
            // SAVE USER
            // --------------------------------------

            if ($stmt->execute()) {


                // ==================================
                // CREATE NOTIFICATION
                // ==================================

                createNotification(
                    $conn,
                    "New User Added",
                    $fullname .
                        " has been added as a new system user.",
                    "bi-person-plus-fill",
                    "success"
                );


                $stmt->close();


                // --------------------------------------
                // REDIRECT
                // --------------------------------------

                header("Location: index.php?success=1");
                exit();
            } else {


                $error = "Failed to add user: "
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

            <div class="card-header bg-success text-white">

                <h4 class="mb-0">

                    <i class="bi bi-person-plus me-1"></i>

                    Add New User

                </h4>

            </div>


            <!-- ==================================
                 BODY
            =================================== -->

            <div class="card-body">


                <!-- ERROR MESSAGE -->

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


                        <!-- FULL NAME -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="fullname"
                                class="form-control"
                                required>

                        </div>


                        <!-- USERNAME -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                required>

                        </div>


                        <!-- EMAIL -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>


                        <!-- PASSWORD -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>


                        <!-- ROLE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Role
                            </label>

                            <select
                                name="role"
                                class="form-select"
                                required>

                                <option value="Administrator">
                                    Administrator
                                </option>

                                <option value="Registrar">
                                    Registrar
                                </option>

                                <option value="Staff">
                                    Staff
                                </option>

                            </select>

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required>

                                <option value="Active">
                                    Active
                                </option>

                                <option value="Inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>


                    </div>


                    <!-- ==================================
                         BUTTONS
                    =================================== -->

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-check-circle me-1"></i>

                        Save User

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
