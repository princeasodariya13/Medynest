<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$did = intval($_GET['id']);
$success = $error = '';

if (isset($_POST['submit'])) {
    $name   = trim($_POST['doctorName']);
    $spec   = trim($_POST['specilization']);
    $addr   = trim($_POST['address']);
    $fees   = trim($_POST['docFees']);
    $phone  = trim($_POST['contactno']);
    $email  = trim($_POST['docEmail']);

    $sql = mysqli_query($con, "UPDATE doctors SET specilization='$spec', doctorName='$name', address='$addr', docFees='$fees', contactno='$phone', docEmail='$email' WHERE id='$did'");
    if ($sql) {
        $success = "Doctor details updated successfully!";
    } else {
        $error = "Failed to update details. Try again.";
    }
}

$doc = mysqli_query($con, "SELECT * FROM doctors WHERE id='$did'");
$docRow = mysqli_fetch_assoc($doc);
if (!$docRow) {
    header("Location: manage-doctors.php");
    exit();
}

$specs = mysqli_query($con, "SELECT * FROM doctorspecilization ORDER BY specilization");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Doctor – Admin | MediHub</title>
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
      <h1 class="page-title">Edit Doctor</h1>
      <p class="breadcrumb">Admin &rsaquo; Doctors &rsaquo; Edit Doctor</p>

      <?php if ($success): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= $error ?></div><?php endif; ?>

      <div class="form-card" style="max-width:700px;">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label>Doctor Full Name</label>
              <input type="text" name="doctorName" class="form-control" value="<?= htmlspecialchars($docRow['doctorName']) ?>" required>
            </div>
            <div class="form-group">
              <label>Specialization</label>
              <select name="specilization" class="form-control" required>
                <option value="<?= htmlspecialchars($docRow['specilization']) ?>"><?= htmlspecialchars($docRow['specilization']) ?></option>
                <?php while ($s = mysqli_fetch_assoc($specs)): ?>
                  <?php if ($s['specilization'] != $docRow['specilization']): ?>
                    <option value="<?= htmlspecialchars($s['specilization']) ?>"><?= htmlspecialchars($s['specilization']) ?></option>
                  <?php endif; ?>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" name="docEmail" class="form-control" value="<?= htmlspecialchars($docRow['docEmail']) ?>" required>
            </div>
            <div class="form-group">
              <label>Contact Number</label>
              <input type="number" name="contactno" class="form-control" value="<?= htmlspecialchars($docRow['contactno']) ?>" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Consultation Fees (₹)</label>
              <input type="number" name="docFees" class="form-control" value="<?= htmlspecialchars($docRow['docFees']) ?>" required>
            </div>
            <div class="form-group">
              <label>Address</label>
              <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($docRow['address']) ?>">
            </div>
          </div>
          <br>
          <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Doctor</button>
          <a href="manage-doctors.php" class="btn btn-outline" style="margin-left:10px;">Back to Doctors</a>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
