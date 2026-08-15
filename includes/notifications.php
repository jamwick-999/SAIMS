<?php

/*
|--------------------------------------------------------------------------
| SAIMS NOTIFICATION SYSTEM
|--------------------------------------------------------------------------
| File: includes/notification.php
|
| Handles:
| - Create notifications
| - Get all notifications
| - Get unread count
| - Get recent notifications
| - Mark as read
| - Mark as unread
| - Delete notifications
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| CREATE NOTIFICATION
|--------------------------------------------------------------------------
*/

if (!function_exists('createNotification')) {

    function createNotification(
        $conn,
        $title,
        $message,
        $icon = 'bi-bell-fill',
        $color = 'primary'
    ) {

        $sql = "
            INSERT INTO notifications
            (
                title,
                message,
                icon,
                color,
                is_read,
                created_at
            )
            VALUES (?, ?, ?, ?, 0, NOW())
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $title,
            $message,
            $icon,
            $color
        );

        $result = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $result;
    }
}


/*
|--------------------------------------------------------------------------
| GET ALL NOTIFICATIONS
|--------------------------------------------------------------------------
*/

if (!function_exists('getAllNotifications')) {

    function getAllNotifications($conn)
    {

        $sql = "
            SELECT
                id,
                title,
                message,
                icon,
                color,
                is_read,
                created_at
            FROM notifications
            ORDER BY created_at DESC
        ";

        return mysqli_query($conn, $sql);
    }
}


/*
|--------------------------------------------------------------------------
| GET UNREAD NOTIFICATION COUNT
|--------------------------------------------------------------------------
*/

if (!function_exists('getUnreadNotificationCount')) {

    function getUnreadNotificationCount($conn)
    {

        $sql = "
            SELECT COUNT(*) AS unread_count
            FROM notifications
            WHERE is_read = 0
        ";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            return 0;
        }

        $row = mysqli_fetch_assoc($result);

        return (int)($row['unread_count'] ?? 0);
    }
}


/*
|--------------------------------------------------------------------------
| GET RECENT NOTIFICATIONS
|--------------------------------------------------------------------------
*/

if (!function_exists('getRecentNotifications')) {

    function getRecentNotifications($conn, $limit = 5)
    {

        $limit = max(1, (int)$limit);

        $sql = "
            SELECT
                id,
                title,
                message,
                icon,
                color,
                is_read,
                created_at
            FROM notifications
            ORDER BY created_at DESC
            LIMIT $limit
        ";

        return mysqli_query($conn, $sql);
    }
}


/*
|--------------------------------------------------------------------------
| MARK AS READ
|--------------------------------------------------------------------------
*/

if (!function_exists('markNotificationAsRead')) {

    function markNotificationAsRead($conn, $notificationId)
    {

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $sql = "
            UPDATE notifications
            SET is_read = 1
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $notificationId
        );

        $result = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $result;
    }
}


/*
|--------------------------------------------------------------------------
| MARK AS UNREAD
|--------------------------------------------------------------------------
*/

if (!function_exists('markNotificationAsUnread')) {

    function markNotificationAsUnread($conn, $notificationId)
    {

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $sql = "
            UPDATE notifications
            SET is_read = 0
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $notificationId
        );

        $result = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $result;
    }
}


/*
|--------------------------------------------------------------------------
| DELETE NOTIFICATION
|--------------------------------------------------------------------------
*/

if (!function_exists('deleteNotification')) {

    function deleteNotification($conn, $notificationId)
    {

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $sql = "
            DELETE FROM notifications
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $notificationId
        );

        $result = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $result;
    }
}


/*
|--------------------------------------------------------------------------
| NAVBAR VARIABLES
|--------------------------------------------------------------------------
|
| These variables are automatically available after including
| this file.
|--------------------------------------------------------------------------
*/

$unreadCount = getUnreadNotificationCount($conn);

$notificationCount = $unreadCount;

$recentNotifications = getRecentNotifications($conn, 5);
