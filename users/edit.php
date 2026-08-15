<?php

/*
|--------------------------------------------------------------------------
| TESDA SAIMS
| Edit User
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

require_once "../includes/notification_functions.php";


/*
|--------------------------------------------------------------------------
| AUTHORIZATION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit;
}


/*
|--------------------------------------------------------------------------
| USER SESSION
|--------------------------------------------------------------------------
*/

$fullname =
    $_SESSION['fullname']
    ?? 'System Administrator';

$role =
    $_SESSION['role']
    ?? 'Administrator';


/*
|--------------------------------------------------------------------------
| GET USER ID
|--------------------------------------------------------------------------
*/

$id =
    isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($id <= 0) {

    header("Location: index.php");

    exit;
}


/*
|--------------------------------------------------------------------------
| VARIABLES
|--------------------------------------------------------------------------
*/

$error = '';

$user = null;


/*
|--------------------------------------------------------------------------
| LOAD USER
|--------------------------------------------------------------------------
*/

$stmt =
    $conn->prepare("
        SELECT
            id,
            fullname,
            username,
            email,
            role,
            status
        FROM users
        WHERE id = ?
        LIMIT 1
    ");


if (!$stmt) {

    die("Database error: "
        . htmlspecialchars(
            $conn->error,
            ENT_QUOTES,
            'UTF-8'
        ));
}


$stmt->bind_param(
    'i',
    $id
);


$stmt->execute();


$result =
    $stmt->get_result();


$user =
    $result->fetch_assoc();


$stmt->close();


if (!$user) {

    header("Location: index.php");

    exit;
}


/*
|--------------------------------------------------------------------------
| UPDATE USER
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $fullnameInput =
        trim(
            $_POST['fullname']
                ?? ''
        );


    $usernameInput =
        trim(
            $_POST['username']
                ?? ''
        );


    $emailInput =
        trim(
            $_POST['email']
                ?? ''
        );


    $roleInput =
        trim(
            $_POST['role']
                ?? ''
        );


    $statusInput =
        trim(
            $_POST['status']
                ?? ''
        );


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        $fullnameInput === ''
        ||
        $usernameInput === ''
        ||
        $emailInput === ''
        ||
        $roleInput === ''
        ||
        $statusInput === ''
    ) {

        $error =
            'Please complete all required fields.';
    } elseif (
        !filter_var(
            $emailInput,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error =
            'Please enter a valid email address.';
    } elseif (
        !in_array(
            $roleInput,
            [
                'Administrator',
                'Registrar',
                'Staff'
            ],
            true
        )
    ) {

        $error =
            'Invalid user role.';
    } elseif (
        !in_array(
            $statusInput,
            [
                'Active',
                'Inactive'
            ],
            true
        )
    ) {

        $error =
            'Invalid user status.';
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE USERNAME
    |--------------------------------------------------------------------------
    */

    if ($error === '') {

        $stmt =
            $conn->prepare("
                SELECT id
                FROM users
                WHERE username = ?
                AND id != ?
                LIMIT 1
            ");


        if ($stmt) {

            $stmt->bind_param(
                'si',
                $usernameInput,
                $id
            );


            $stmt->execute();


            $duplicate =
                $stmt->get_result();


            if (
                $duplicate
                &&
                $duplicate->num_rows > 0
            ) {

                $error =
                    'Username is already being used by another user.';
            }


            $stmt->close();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE EMAIL
    |--------------------------------------------------------------------------
    */

    if ($error === '') {

        $stmt =
            $conn->prepare("
                SELECT id
                FROM users
                WHERE email = ?
                AND id != ?
                LIMIT 1
            ");


        if ($stmt) {

            $stmt->bind_param(
                'si',
                $emailInput,
                $id
            );


            $stmt->execute();


            $duplicate =
                $stmt->get_result();


            if (
                $duplicate
                &&
                $duplicate->num_rows > 0
            ) {

                $error =
                    'Email address is already being used by another user.';
            }


            $stmt->close();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    if ($error === '') {


        $stmt =
            $conn->prepare("
                UPDATE users
                SET
                    fullname = ?,
                    username = ?,
                    email = ?,
                    role = ?,
                    status = ?
                WHERE id = ?
            ");


        if (!$stmt) {

            $error =
                'Unable to prepare update request.';
        } else {


            $stmt->bind_param(
                'sssssi',
                $fullnameInput,
                $usernameInput,
                $emailInput,
                $roleInput,
                $statusInput,
                $id
            );


            if ($stmt->execute()) {


                /*
                |--------------------------------------------------------------------------
                | NOTIFICATION
                |--------------------------------------------------------------------------
                */

                createNotification(
                    $conn,
                    'User Updated',
                    $fullnameInput
                        . ' ('
                        . $usernameInput
                        . ') has been updated successfully.',
                    'bi-person-gear',
                    'primary'
                );


                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                header(
                    "Location: view.php?id="
                        . $id
                        . "&updated=1"
                );

                exit;
            } else {

                $error =
                    'Unable to update user. '
                    . $stmt->error;
            }


            $stmt->close();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | KEEP FORM VALUES
    |--------------------------------------------------------------------------
    */

    if ($error !== '') {

        $user['fullname'] =
            $fullnameInput;

        $user['username'] =
            $usernameInput;

        $user['email'] =
            $emailInput;

        $user['role'] =
            $roleInput;

        $user['status'] =
            $statusInput;
    }
}


/*
|--------------------------------------------------------------------------
| NAVBAR
|--------------------------------------------------------------------------
*/

include "../includes/navbar.php";

?>


<!-- =========================================================
     CONTENT
========================================================= -->

<div class="container-fluid px-4 py-4">


    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">


        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-person-gear me-2"></i>

                Edit User

            </h3>


            <p class="text-muted mb-0">

                Update user account information.

            </p>

        </div>


        <a
            href="index.php"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back

        </a>


    </div>


    <!-- ERROR -->

    <?php if (!empty($error)): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- FORM CARD -->

    <div class="card border-0 shadow-sm">


        <div class="card-header bg-warning py-3">

            <h5 class="mb-0 fw-bold">

                <i class="bi bi-person-vcard me-2"></i>

                User Information

            </h5>

        </div>


        <div class="card-body p-4">


            <form
                method="POST"
                autocomplete="off">


                <div class="row g-3">


                    <!-- FULL NAME -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Full Name

                        </label>


                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $user['fullname'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                            required>

                    </div>


                    <!-- USERNAME -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Username

                        </label>


                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $user['username'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                            required>

                    </div>


                    <!-- EMAIL -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Email

                        </label>


                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                        $user['email'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                            required>

                    </div>


                    <!-- ROLE -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Role

                        </label>


                        <select
                            name="role"
                            class="form-select"
                            required>


                            <option
                                value="Administrator"
                                <?= $user['role'] === 'Administrator'
                                    ? 'selected'
                                    : ''
                                ?>>

                                Administrator

                            </option>


                            <option
                                value="Registrar"
                                <?= $user['role'] === 'Registrar'
                                    ? 'selected'
                                    : ''
                                ?>>

                                Registrar

                            </option>


                            <option
                                value="Staff"
                                <?= $user['role'] === 'Staff'
                                    ? 'selected'
                                    : ''
                                ?>>

                                Staff

                            </option>


                        </select>

                    </div>


                    <!-- STATUS -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Status

                        </label>


                        <select
                            name="status"
                            class="form-select"
                            required>


                            <option
                                value="Active"
                                <?= $user['status'] === 'Active'
                                    ? 'selected'
                                    : ''
                                ?>>

                                Active

                            </option>


                            <option
                                value="Inactive"
                                <?= $user['status'] === 'Inactive'
                                    ? 'selected'
                                    : ''
                                ?>>

                                Inactive

                            </option>


                        </select>

                    </div>


                </div>


                <!-- BUTTONS -->

                <div class="d-flex gap-2 mt-4">


                    <button
                        type="submit"
                        class="btn btn-warning px-4">

                        <i class="bi bi-save me-1"></i>

                        Update User

                    </button>


                    <a
                        href="index.php"
                        class="btn btn-secondary px-4">

                        Cancel

                    </a>


                </div>


            </form>


        </div>


    </div>


</div>