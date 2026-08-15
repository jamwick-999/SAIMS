<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$current = $_POST['current_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if($new != $confirm){

    $_SESSION['error']="New passwords do not match.";

    header("Location: change_password.php");
    exit();

}

$stmt=$conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$user=$stmt->get_result()->fetch_assoc();

if(!password_verify($current,$user['password'])){

    $_SESSION['error']="Current password is incorrect.";

    header("Location: change_password.php");
    exit();

}

$newPassword=password_hash($new,PASSWORD_DEFAULT);

$stmt=$conn->prepare("UPDATE users SET password=? WHERE id=?");
$stmt->bind_param("si",$newPassword,$user_id);

if($stmt->execute()){

    $_SESSION['success']="Password updated successfully.";

}else{

    $_SESSION['error']="Unable to update password.";

}

header("Location: change_password.php");
exit();