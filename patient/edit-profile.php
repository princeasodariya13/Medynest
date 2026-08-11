<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_patient_login();

$success = $error = '';
$userId  = $_SESSION['id'];
$row     = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM users WHERE id='$userId'"));

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($con, trim($_POST['fullName']));
    $addr    = mysqli_real_escape_string($con, trim($_POST['address']));
    $city    = mysqli_real_escape_string($con, trim($_POST['city']));
    $gender  = mysqli_real_escape_string($con, trim($_POST['gender']));
    $picPath = $row['profile_pic'];

    if (!empty($_FILES['profile_pic']['name'])) {
        $ext     = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $picPath = "uploads/profile_pics/" . uniqid() . ".$ext";
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../$picPath");
        }
    }

    mysqli_query($con, "UPDATE users SET fullName='$name', address='$addr', city='$city', gender='$gender', profile_pic='$picPath' WHERE id='$userId'");
    $success = "Profile updated!";
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM users WHERE id='$userId'"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Profile – Patient | MediHub</title>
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
      <p class="breadcrumb">Patient &rsaquo; My Profile</p>
      <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
      <div class="form-card" style="max-width:500px;">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group"><label>Full Name</label><input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($row['fullName']) ?>" required></div>
          <div class="form-group"><label>Email (read-only)</label><input type="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" disabled></div>
          <div class="form-group"><label>Gender</label>
            <select name="gender" class="form-control">
              <option <?= $row['gender']=='male'?'selected':'' ?>>male</option>
              <option <?= $row['gender']=='female'?'selected':'' ?>>female</option>
              <option <?= $row['gender']=='other'?'selected':'' ?>>other</option>
            </select>
          </div>
          <div class="form-group"><label>Address</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($row['address']) ?>"></div>
          <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($row['city']) ?>"></div>
          <div class="form-group"><label>Profile Picture</label><input type="file" name="profile_pic" class="form-control" accept="image/*"></div>
          <br><button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Profile</button>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
