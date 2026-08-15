<?php

/*
|--------------------------------------------------------------------------
| SAIMS NOTIFICATION FUNCTIONS
|--------------------------------------------------------------------------
| File:
| includes/notification_functions.php
|
| Handles:
| - Creating notifications
| - Getting unread notification count
| - Getting recent notifications
| - Getting all notifications
| - Marking notifications as read
| - Marking notifications as unread
| - Marking all notifications as read
| - Deleting notifications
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

        if (!$conn) {
            return false;
        }

        $stmt = $conn->prepare("
            INSERT INTO notifications
            (
                title,
                message,
                icon,
                color,
                is_read,
                created_at
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                0,
                NOW()
            )
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssss",
            $title,
            $message,
            $icon,
            $color
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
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

        if (!$conn) {
            return 0;
        }

        $result = $conn->query("
            SELECT COUNT(*) AS total
            FROM notifications
            WHERE is_read = 0
        ");

        if (!$result) {
            return 0;
        }

        $row = $result->fetch_assoc();

        return (int)($row['total'] ?? 0);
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

        if (!$conn) {
            return null;
        }

        $limit = (int)$limit;

        if ($limit < 1) {
            $limit = 5;
        }

        /*
        |--------------------------------------------------------------
        | LIMIT is converted to integer before being placed in SQL.
        |--------------------------------------------------------------
        */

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
            LIMIT {$limit}
        ";

        $result = $conn->query($sql);

        if (!$result) {
            return null;
        }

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

        if (!$conn) {
            return null;
        }

        $result = $conn->query("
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
        ");

        if (!$result) {
            return null;
        }

        return $result;
    }
}


/*
|--------------------------------------------------------------------------
| MARK NOTIFICATION AS READ
|--------------------------------------------------------------------------
*/

if (!function_exists('markNotificationAsRead')) {

    function markNotificationAsRead($conn, $notificationId)
    {

        if (!$conn) {
            return false;
        }

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $stmt = $conn->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "i",
            $notificationId
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}


/*
|--------------------------------------------------------------------------
| MARK NOTIFICATION AS UNREAD
|--------------------------------------------------------------------------
*/

if (!function_exists('markNotificationAsUnread')) {

    function markNotificationAsUnread($conn, $notificationId)
    {

        if (!$conn) {
            return false;
        }

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $stmt = $conn->prepare("
            UPDATE notifications
            SET is_read = 0
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "i",
            $notificationId
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}


/*
|--------------------------------------------------------------------------
| MARK ALL NOTIFICATIONS AS READ
|--------------------------------------------------------------------------
*/

if (!function_exists('markAllNotificationsAsRead')) {

    function markAllNotificationsAsRead($conn)
    {

        if (!$conn) {
            return false;
        }

        $stmt = $conn->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE is_read = 0
        ");

        if (!$stmt) {
            return false;
        }

        $success = $stmt->execute();

        $stmt->close();

        return $success;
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

        if (!$conn) {
            return false;
        }

        $notificationId = (int)$notificationId;

        if ($notificationId <= 0) {
            return false;
        }

        $stmt = $conn->prepare("
            DELETE FROM notifications
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "i",
            $notificationId
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}
