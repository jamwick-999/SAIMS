<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";
require_once "../includes/notification_functions.php";


/*
|--------------------------------------------------------------------------
| CHECK SCHOLAR ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| GET SCHOLAR INFORMATION BEFORE DELETE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        scholar_no,
        firstname,
        middlename,
        lastname
    FROM scholars
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$scholar = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| SCHOLAR NOT FOUND
|--------------------------------------------------------------------------
*/

if (!$scholar) {
    header("Location: index.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| BUILD SCHOLAR NAME
|--------------------------------------------------------------------------
*/

$scholarName = trim(
    $scholar["firstname"] . " " .
        $scholar["middlename"] . " " .
        $scholar["lastname"]
);

$scholarNo = $scholar["scholar_no"];


/*
|--------------------------------------------------------------------------
| DELETE SCHOLAR
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    DELETE FROM scholars
    WHERE id = ?
");

$stmt->bind_param("i", $id);


if ($stmt->execute()) {

    $stmt->close();


    /*
    |--------------------------------------------------------------------------
    | CREATE DELETE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    createNotification(
        $conn,
        "Scholar Deleted",
        "Scholar " . $scholarName .
            " (" . $scholarNo . ") has been deleted from the system.",
        "bi-trash-fill",
        "danger"
    );


    /*
    |--------------------------------------------------------------------------
    | RETURN TO SCHOLARS PAGE
    |--------------------------------------------------------------------------
    */

    header("Location: index.php?deleted=1");
    exit();
} else {

    $stmt->close();

    echo "Unable to delete scholar.";
}
