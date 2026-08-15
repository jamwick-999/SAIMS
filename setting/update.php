<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $system_name       = trim($_POST['system_name']);
    $organization_name = trim($_POST['organization_name']);
    $academic_year     = trim($_POST['academic_year']);
    $timezone          = trim($_POST['timezone']);
    $footer_text       = trim($_POST['footer_text']);

    // Get current logo
    $result = $conn->query("SELECT logo FROM settings WHERE id=1");
    $setting = $result->fetch_assoc();

    $logoName = $setting['logo'];
    // Upload new logo if selected
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

        // Absolute upload folder
        $uploadDir = __DIR__ . "/../assets/uploads/logo/";

        // Create folder if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));

        $allowed = ['png', 'jpg', 'jpeg'];

        if (in_array($extension, $allowed)) {

            $logoName = "logo_" . time() . "." . $extension;

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $logoName)) {

                // Delete previous logo
                if (!empty($setting['logo'])) {

                    $oldLogo = $uploadDir . $setting['logo'];

                    if (file_exists($oldLogo)) {
                        unlink($oldLogo);
                    }
                }

            } else {

                $_SESSION['error'] = "Unable to upload logo.";

                header("Location: /saims/setting/index.php");
                exit();
            }

        } else {

            $_SESSION['error'] = "Only PNG, JPG and JPEG files are allowed.";

            header("Location: /saims/setting/index.php");
            exit();
        }
    }

    $stmt = $conn->prepare("
        UPDATE settings
        SET
            system_name=?,
            organization_name=?,
            logo=?,
            academic_year=?,
            timezone=?,
            footer_text=?
        WHERE id=1
    ");

    $stmt->bind_param(
        "ssssss",
        $system_name,
        $organization_name,
        $logoName,
        $academic_year,
        $timezone,
        $footer_text
    );

    if ($stmt->execute()) {

        $_SESSION['success'] = "System settings updated successfully.";

    } else {

        $_SESSION['error'] = "Database update failed: " . $conn->error;

    }

    $stmt->close();
}

header("Location: /saims/setting/index.php");
exit();