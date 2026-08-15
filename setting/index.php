<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("SELECT * FROM settings LIMIT 1");

if (!$result) {
    die("SQL Error: " . $conn->error);
}

$setting = $result->fetch_assoc();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">
    <?= $_SESSION['success']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-danger alert-dismissible fade show">
    <?= $_SESSION['error']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<?php unset($_SESSION['error']); endif; ?>


<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="bi bi-gear-fill"></i>
System Settings
</h4>
</div>
<div class="card-body">

<form action="/saims/setting/update.php" method="POST" enctype="multipart/form-data">

<!-- LOGO -->

<div class="mb-4">

<label class="form-label fw-bold">

System Logo

</label>

<br>

<?php if(!empty($setting['logo'])): ?>

<img
src="../assets/uploads/logo/<?= htmlspecialchars($setting['logo']) ?>"
width="140"
class="img-thumbnail mb-3">

<br>

<?php endif; ?>

<input
type="file"
name="logo"
class="form-control"
accept=".png,.jpg,.jpeg">

<small class="text-muted">

Upload PNG or JPG logo.

</small>
</div>
<!-- SYSTEM NAME -->

<div class="row">

<div class="col-md-6">

<label class="form-label">

System Name

</label>

<input
type="text"
name="system_name"
class="form-control"
value="<?= htmlspecialchars($setting['system_name']) ?>"
required>

</div>

<div class="col-md-6">

<label class="form-label">

Organization Name

</label>

<input
type="text"
name="organization_name"
class="form-control"
value="<?= htmlspecialchars($setting['organization_name']) ?>"
required>

</div>

</div>

<!-- ACADEMIC YEAR -->

<div class="row mt-3">

<div class="col-md-6">

<label class="form-label">

Academic Year

</label>

<input
type="text"
name="academic_year"
class="form-control"
value="<?= htmlspecialchars($setting['academic_year']) ?>">

</div>

<div class="col-md-6">

<label class="form-label">

Timezone

</label>

<input
type="text"
name="timezone"
class="form-control"
value="<?= htmlspecialchars($setting['timezone']) ?>">

</div>

</div>

<!-- FOOTER -->

<div class="mt-3">

<label class="form-label">

Footer Text

</label>

<textarea
name="footer_text"
class="form-control"
rows="3"><?= htmlspecialchars($setting['footer_text']) ?></textarea>

</div>

<!-- SAVE -->

<div class="mt-4">

<button
type="submit"
class="btn btn-primary">

<i class="bi bi-save"></i>

Save Changes

</button>

</div>

</form>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>