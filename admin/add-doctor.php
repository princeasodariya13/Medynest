<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$success = $error = '';
if (isset($_POST['submit'])) {
    $name   = trim($_POST['doctorName']);
    $spec   = trim($_POST['specilization']);
    $addr   = trim($_POST['address']);
    $fees   = trim($_POST['docFees']);
    $phone  = trim($_POST['contactno']);
    $email  = trim($_POST['docEmail']);
    $pass   = md5(trim($_POST['password']));

    $check = mysqli_query($con, "SELECT id FROM doctors WHERE docEmail='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email is already registered.";
    } else {
        $sql = mysqli_query($con, "INSERT INTO doctors(specilization,doctorName,address,docFees,contactno,docEmail,password,profile_pic)
                                   VALUES('$spec','$name','$addr','$fees','$phone','$email','$pass','')");
        if ($sql) {
            $_SESSION['msg'] = "Doctor added successfully!";
            header("Location: manage-doctors.php");
            exit();
        } else {
            $error = "Failed to add doctor. Try again.";
        }
    }
}
$specs = mysqli_query($con, "SELECT * FROM doctorspecilization ORDER BY specilization");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Doctor – Admin | MediHub</title>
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
      <h1 class="page-title">Add Doctor</h1>
      <p class="breadcrumb">Admin &rsaquo; Doctors &rsaquo; Add Doctor</p>

      <?php if ($error): ?><div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= $error ?></div><?php endif; ?>

      <div class="form-card" style="max-width:700px;">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label>Doctor Full Name</label>
              <input type="text" name="doctorName" class="form-control" placeholder="Dr. Full Name" required>
            </div>
            <div class="form-group">
              <label>Specialization</label>
              <select name="specilization" class="form-control" required>
                <option value="">-- Select --</option>
                <?php while ($s = mysqli_fetch_assoc($specs)): ?>
                  <option value="<?= htmlspecialchars($s['specilization']) ?>"><?= htmlspecialchars($s['specilization']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" name="docEmail" class="form-control" placeholder="doctor@hospital.com" required>
            </div>
            <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" class="form-control" placeholder="Initial password" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Contact Number</label>
              <input type="number" name="contactno" class="form-control" placeholder="Mobile number" required>
            </div>
            <div class="form-group">
              <label>Consultation Fees (₹)</label>
              <input type="number" name="docFees" class="form-control" placeholder="e.g. 500" required>
            </div>
          </div>
          <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control" placeholder="Clinic/Hospital address">
          </div>
          <br>
          <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-user-plus"></i> Add Doctor</button>
          <a href="manage-doctors.php" class="btn btn-outline" style="margin-left:10px;">Cancel</a>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
