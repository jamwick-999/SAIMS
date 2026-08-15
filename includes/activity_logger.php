<?php

function logActivity($conn, $user_id, $fullname, $action, $module)
{
    $stmt = $conn->prepare("
        INSERT INTO activity_logs
        (user_id, fullname, action, module)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isss",
        $user_id,
        $fullname,
        $action,
        $module
    );

    $stmt->execute();
    $stmt->close();
}