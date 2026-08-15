<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";
require_once "../includes/notification_functions.php";
require_once "../includes/notification_functions.php";


/*
|--------------------------------------------------------------------------
| NOTIFICATION ACTIONS
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if ($action === "mark_all_read") {

        markAllNotificationsAsRead($conn);

        header("Location: index.php");
        exit();
    }
}


/*
|--------------------------------------------------------------------------
| HANDLE NOTIFICATION ACTIONS
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";
    $notificationId = (int)($_POST["notification_id"] ?? 0);

    if ($notificationId > 0) {

        switch ($action) {

            /*
            |--------------------------------------------------------------------------
            | MARK AS READ
            |--------------------------------------------------------------------------
            */

            case "read":

                markNotificationAsRead(
                    $conn,
                    $notificationId
                );

                break;


            /*
            |--------------------------------------------------------------------------
            | MARK AS UNREAD
            |--------------------------------------------------------------------------
            */

            case "unread":

                markNotificationAsUnread(
                    $conn,
                    $notificationId
                );

                break;


            /*
            |--------------------------------------------------------------------------
            | DELETE
            |--------------------------------------------------------------------------
            */

            case "delete":

                deleteNotification(
                    $conn,
                    $notificationId
                );

                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PREVENT FORM RESUBMISSION
    |--------------------------------------------------------------------------
    */

    header("Location: index.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| GET ALL NOTIFICATIONS
|--------------------------------------------------------------------------
*/

$result = getAllNotifications($conn);


/*
|--------------------------------------------------------------------------
| GET UNREAD COUNT
|--------------------------------------------------------------------------
*/

$unreadCount = getUnreadNotificationCount($conn);


include "../includes/header.php";
include "../includes/sidebar.php";

?>


<div class="content">


    <?php include "../includes/navbar.php"; ?>


    <div class="container-fluid mt-4">


        <!-- ==========================================================
             PAGE HEADER
        =========================================================== -->

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                <i class="bi bi-bell-fill"></i>
                Notifications
            </h4>

            <?php if ($result->num_rows > 0): ?>

                <form method="POST" class="mb-0">

                    <input
                        type="hidden"
                        name="action"
                        value="mark_all_read">

                    <button
                        type="submit"
                        class="btn btn-light btn-sm"
                        onclick="return confirm('Mark all notifications as read?');">

                        <i class="bi bi-check2-all me-1"></i>
                        Mark All as Read

                    </button>

                </form>

            <?php endif; ?>

        </div>

        <?php if ($unreadCount > 0): ?>

            <span class="badge bg-primary fs-6">

                <?= $unreadCount ?>

                unread

            </span>

        <?php endif; ?>

    </div>


    <!-- ==========================================================
             NOTIFICATION CARD
        =========================================================== -->

    <div class="card shadow-sm border-0">


        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">


            <div>

                <i class="bi bi-bell-fill me-2"></i>

                <strong>
                    All Notifications
                </strong>

            </div>


            <span>

                <?= $result ? $result->num_rows : 0 ?>

                Records

            </span>


        </div>


        <div class="card-body p-0">


            <?php if ($result && $result->num_rows > 0): ?>


                <div class="list-group list-group-flush">


                    <?php while ($row = $result->fetch_assoc()): ?>


                        <?php

                        $notificationId =
                            (int)$row["id"];

                        $isRead =
                            (int)$row["is_read"] === 1;

                        $icon =
                            htmlspecialchars(
                                $row["icon"] ?? "bi-bell-fill",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                        $color =
                            htmlspecialchars(
                                $row["color"] ?? "primary",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                        $title =
                            htmlspecialchars(
                                $row["title"] ?? "Notification",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                        $message =
                            htmlspecialchars(
                                $row["message"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                        $createdAt = "";

                        if (!empty($row["created_at"])) {

                            $timestamp =
                                strtotime(
                                    $row["created_at"]
                                );

                            if ($timestamp !== false) {

                                $createdAt =
                                    date(
                                        "F d, Y h:i A",
                                        $timestamp
                                    );
                            }
                        }

                        ?>


                        <!-- ==================================================
                                 NOTIFICATION ITEM
                            =================================================== -->

                        <div
                            class="list-group-item p-3
                                <?= !$isRead ? 'bg-light border-start border-primary border-4' : '' ?>">


                            <div class="d-flex align-items-start">


                                <!-- ==================================================
                                         ICON
                                    =================================================== -->

                                <div
                                    class="rounded-circle
                                        bg-<?= $color ?>
                                        text-white
                                        d-flex
                                        justify-content-center
                                        align-items-center
                                        me-3 flex-shrink-0"
                                    style="
                                            width:45px;
                                            height:45px;
                                        ">

                                    <i class="bi <?= $icon ?>"></i>

                                </div>


                                <!-- ==================================================
                                         CONTENT
                                    =================================================== -->

                                <div class="flex-grow-1">


                                    <div class="d-flex align-items-center gap-2 mb-1">


                                        <h6 class="fw-bold mb-0">

                                            <?= $title ?>

                                        </h6>


                                        <?php if (!$isRead): ?>

                                            <span class="badge bg-primary">

                                                New

                                            </span>

                                        <?php endif; ?>


                                    </div>


                                    <p class="mb-1 text-dark">

                                        <?= $message ?>

                                    </p>


                                    <small class="text-muted">

                                        <i class="bi bi-clock me-1"></i>

                                        <?= $createdAt ?>

                                    </small>


                                </div>


                                <!-- ==================================================
                                         ACTIONS
                                    =================================================== -->

                                <div class="ms-3 d-flex gap-1">


                                    <?php if (!$isRead): ?>

                                        <!-- MARK AS READ -->

                                        <form
                                            method="POST"
                                            class="d-inline">

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="read">

                                            <input
                                                type="hidden"
                                                name="notification_id"
                                                value="<?= $notificationId ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-success"
                                                title="Mark as read">

                                                <i class="bi bi-check2"></i>

                                            </button>

                                        </form>


                                    <?php else: ?>

                                        <!-- MARK AS UNREAD -->

                                        <form
                                            method="POST"
                                            class="d-inline">

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="unread">

                                            <input
                                                type="hidden"
                                                name="notification_id"
                                                value="<?= $notificationId ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Mark as unread">

                                                <i class="bi bi-envelope"></i>

                                            </button>

                                        </form>

                                    <?php endif; ?>


                                    <!-- DELETE -->

                                    <form
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this notification?');">

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete">

                                        <input
                                            type="hidden"
                                            name="notification_id"
                                            value="<?= $notificationId ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete notification">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>


                                </div>


                            </div>


                        </div>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <!-- ==================================================
                         NO NOTIFICATIONS
                    =================================================== -->

                <div class="text-center py-5">


                    <i
                        class="bi bi-bell-slash text-muted"
                        style="font-size:50px;"></i>


                    <h5 class="mt-3">

                        No notifications

                    </h5>


                    <p class="text-muted mb-0">

                        You don't have any notifications yet.

                    </p>


                </div>


            <?php endif; ?>


        </div>

    </div>


</div>


</div>


<?php include "../includes/footer.php"; ?>