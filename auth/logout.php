<?php
session_start();

require_once "../config/database.php";
require_once "../includes/activity_logger.php";

/*
|--------------------------------------------------------------------------
| Log Logout Activity
|--------------------------------------------------------------------------
*/

if (isset($_SESSION["user_id"])) {

    logActivity(
        $conn,
        $_SESSION["user_id"],
        $_SESSION["fullname"],
        "Logged out",
        "Authentication"
    );

}

/*
|--------------------------------------------------------------------------
| Destroy Session
|--------------------------------------------------------------------------
*/

session_unset();
session_destroy();

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header("Location: login.php");
exit();