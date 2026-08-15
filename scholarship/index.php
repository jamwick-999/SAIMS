<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Coming Soon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>🚧 Module Under Construction</h2>

<p>This module is not yet available.</p>

<a href="../dashboard/index.php" class="btn btn-primary">
    Back to Dashboard
</a>

</body>
</html>