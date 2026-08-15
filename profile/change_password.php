<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content">

<?php include "../includes/navbar.php"; ?>

<div class="container-fluid mt-4">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow">

<div class="card-header bg-warning">

<h4 class="mb-0">

<i class="bi bi-key-fill"></i>

Change Password

</h4>

</div>

<div class="card-body">

<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-danger">

<?= $_SESSION['error']; ?>

</div>

<?php unset($_SESSION['error']); endif; ?>

<form action="update_password.php" method="POST">

<div class="mb-3">

<label class="form-label">

Current Password

</label>

<div class="input-group">

<input
type="password"
class="form-control"
name="current_password"
id="currentPassword"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword('currentPassword',this)">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="mb-3">

<label class="form-label">

New Password

</label>

<div class="input-group">

<input
type="password"
class="form-control"
name="new_password"
id="newPassword"
required
onkeyup="checkStrength()">

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword('newPassword',this)">

<i class="bi bi-eye"></i>

</button>

</div>

<small id="strengthText" class="text-muted">

Password Strength

</small>

</div>

<div class="mb-3">

<label class="form-label">

Confirm Password

</label>

<div class="input-group">

<input
type="password"
class="form-control"
name="confirm_password"
id="confirmPassword"
required
onkeyup="checkMatch()">

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword('confirmPassword',this)">

<i class="bi bi-eye"></i>

</button>

</div>

<small id="matchText"></small>

</div>

<button
class="btn btn-warning">

<i class="bi bi-save"></i>

Update Password

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<script>

function togglePassword(id,btn){

let input=document.getElementById(id);

if(input.type==="password"){

input.type="text";

btn.innerHTML='<i class="bi bi-eye-slash"></i>';

}else{

input.type="password";

btn.innerHTML='<i class="bi bi-eye"></i>';

}

}

function checkStrength(){

let pass=document.getElementById("newPassword").value;

let text=document.getElementById("strengthText");

if(pass.length<8){

text.innerHTML="Weak (Minimum 8 characters)";

text.className="text-danger";

}else if(pass.match(/[A-Z]/)&&pass.match(/[0-9]/)&&pass.match(/[!@#$%^&*]/)){

text.innerHTML="Strong Password";

text.className="text-success";

}else{

text.innerHTML="Medium Password";

text.className="text-warning";

}

}

function checkMatch(){

let pass=document.getElementById("newPassword").value;

let confirm=document.getElementById("confirmPassword").value;

let text=document.getElementById("matchText");

if(confirm===""){

text.innerHTML="";

return;

}

if(pass===confirm){

text.innerHTML="Passwords Match";

text.className="text-success";

}else{

text.innerHTML="Passwords Do Not Match";

text.className="text-danger";

}

}

</script>

<?php include "../includes/footer.php"; ?>