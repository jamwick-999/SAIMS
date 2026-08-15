<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];

// Check if allocation exists
$check = $conn->prepare("SELECT id FROM allocations WHERE id = ?");

if (!$check) {
    die("Prepare failed: " . $conn->error);
}

$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?error=notfound");
    exit();
}

try {

    $stmt = $conn->prepare("DELETE FROM allocations WHERE id = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php?deleted=1");
        exit();
    } else {
        header("Location: index.php?error=delete");
        exit();
    }

} catch (mysqli_sql_exception $e) {

    die("Database Error: " . $e->getMessage());

}