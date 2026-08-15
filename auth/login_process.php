<?php
session_start();

require_once "../config/database.php";
require_once "../includes/activity_logger.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database Error: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["role"]     = $user["role"];

            // Log login activity
            logActivity(
                $conn,
                $_SESSION["user_id"],
                $_SESSION["fullname"],
                "Logged in",
                "Authentication"
            );

            header("Location: ../dashboard/index.php");
            exit();

        } else {

            echo "Incorrect password.";

        }

    } else {

        echo "User not found.";

    }

} else {

    header("Location: login.php");
    exit();

}