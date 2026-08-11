<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_patient_login();

$success = $error = '';
$userId  = $_SESSION['id'];

if (isset($_POST['submit'])) {
    $current = md5(trim($_POST['current_password']));
    $new     = md5(trim($_POST['new_password']));
    $confirm = md5(trim($_POST['confirm_password']));

    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT password FROM users WHERE id='$userId'"));

    if ($row['password'] !== $current) {
        $error = "Current password is incorrect.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        mysqli_query($con, "UPDATE users SET password='$new' WHERE id='$userId'");
        $success = "Password changed successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Change Password – Patient | MediHub</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div id="app">
  <?php include("include/sidebar.php"); ?>
  <div class="app-content">
    <?php include("include/header.php"); ?>
    <div class="main-content">
      <h1 class="page-title">Change Password</h1>
      <p class="breadcrumb">Patient &rsaquo; Change Password</p>
      <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <div class="form-card" style="max-width:450px;">
        <form method="POST">
          <div class="form-group"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
          <div class="form-group"><label>New Password</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
          <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
          <br><button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-key"></i> Change Password</button>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
