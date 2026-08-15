<?php

/*
|--------------------------------------------------------------------------
| LOAD DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

if (!isset($conn)) {
    require_once __DIR__ . "/../config/database.php";
}


/*
|--------------------------------------------------------------------------
| LOAD NOTIFICATION FUNCTIONS
|--------------------------------------------------------------------------
*/

require_once __DIR__ . "/notification_functions.php";


/*
|--------------------------------------------------------------------------
| GET UNREAD NOTIFICATION COUNT
|--------------------------------------------------------------------------
*/

$notificationCount = getUnreadNotificationCount($conn);


/*
|--------------------------------------------------------------------------
| USER INFORMATION
|--------------------------------------------------------------------------
*/

$fullname = !empty($fullname)
    ? $fullname
    : ($_SESSION["fullname"] ?? "System Administrator");


$role = !empty($role)
    ? $role
    : ($_SESSION["role"] ?? "Administrator");

?>

<nav class="saims-navbar">

    <!-- =====================================================
         LEFT SIDE
    ====================================================== -->

    <div class="saims-navbar-brand">

        <div class="saims-navbar-title">
            TESDA
        </div>

        <div class="saims-navbar-subtitle">
            Scholarship Allocation and Implementation Monitoring System
        </div>

    </div>


    <!-- =====================================================
         RIGHT SIDE
    ====================================================== -->

    <div class="saims-navbar-right">


        <!-- =================================================
             NOTIFICATIONS
        ================================================== -->

        <div class="saims-notification-wrapper">

            <a
                href="../notifications/index.php"
                class="saims-notification-btn <?= $notificationCount > 0 ? 'has-notifications' : '' ?>"
                title="<?= $notificationCount > 0 ? 'You have unread notifications' : 'Notifications' ?>"
                aria-label="Notifications">

                <i class="bi bi-bell-fill"></i>

                <?php if ($notificationCount > 0): ?>

                    <span class="saims-notification-badge">

                        <?= $notificationCount > 99
                            ? "99+"
                            : $notificationCount ?>

                    </span>

                <?php endif; ?>

            </a>

        </div>


        <!-- =================================================
             USER INFORMATION
        ================================================== -->

        <div class="saims-user-box">

            <div class="saims-user-info">

                <strong>

                    <?= htmlspecialchars(
                        $fullname,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </strong>


                <small>

                    <?= htmlspecialchars(
                        $role,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </small>

            </div>


            <div class="saims-user-icon">

                <i class="bi bi-person-fill"></i>

            </div>

        </div>

    </div>

</nav>