<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$success = $error = '';
$adminId = $_SESSION['id'];
$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM admin WHERE id='$adminId'"));

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($con, trim($_POST['adminName']));
    $contact = mysqli_real_escape_string($con, trim($_POST['contactno']));

    // Handle profile picture upload
    $picPath = $row['profile_pic'];
    if (!empty($_FILES['profile_pic']['name'])) {
        $ext      = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $picPath = "uploads/profile_pics/" . uniqid() . ".$ext";
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../$picPath");
        }
    }

    mysqli_query($con, "UPDATE admin SET adminName='$name', contactno='$contact', profile_pic='$picPath' WHERE id='$adminId'");
    $success = "Profile updated successfully!";
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM admin WHERE id='$adminId'"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Profile – Admin | MediHub</title>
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
      <h1 class="page-title">Edit Profile</h1>
      <p class="breadcrumb">Admin &rsaquo; My Profile</p>

      <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

      <div class="form-card" style="max-width:500px;">
        <div style="text-align:center;margin-bottom:24px;">
          <?php
          $pic = !empty($row['profile_pic']) ? '../' . $row['profile_pic'] : '../assets/images/default.png';
          ?>
          <img src="<?= $pic ?>" alt="Profile" style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid #00c6ff;" onerror="this.onerror=null; this.src='../assets/images/default.png'">
        </div>
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label>Admin Name</label>
            <input type="text" name="adminName" class="form-control" value="<?= htmlspecialchars($row['adminName']) ?>" required>
          </div>
          <div class="form-group">
            <label>Email (read-only)</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" disabled>
          </div>
          <div class="form-group">
            <label>Contact Number</label>
            <input type="number" name="contactno" class="form-control" value="<?= htmlspecialchars($row['contactno']) ?>">
          </div>
          <div class="form-group">
            <label>Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control" accept="image/*">
          </div>
          <br>
          <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Profile</button>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
