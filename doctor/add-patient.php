<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_doctor_login();

$success = $error = '';
$docId   = $_SESSION['id'];

if (isset($_POST['submit'])) {
    $name   = mysqli_real_escape_string($con, trim($_POST['PatientName']));
    $phone  = mysqli_real_escape_string($con, trim($_POST['PatientContno']));
    $email  = mysqli_real_escape_string($con, trim($_POST['PatientEmail']));
    $gender = mysqli_real_escape_string($con, trim($_POST['PatientGender']));
    $addr   = mysqli_real_escape_string($con, trim($_POST['PatientAdd']));
    $age    = (int)$_POST['PatientAge'];
    $medhis = mysqli_real_escape_string($con, trim($_POST['PatientMedhis']));

    $sql = mysqli_query($con, "INSERT INTO tblpatient(Docid,PatientName,PatientContno,PatientEmail,PatientGender,PatientAdd,PatientAge,PatientMedhis)
                               VALUES('$docId','$name','$phone','$email','$gender','$addr','$age','$medhis')");
    if ($sql) {
        $success = "Patient added successfully!";
    } else {
        $error = "Failed to add patient. Try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Patient – Doctor | MediHub</title>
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
      <h1 class="page-title">Add Patient</h1>
      <p class="breadcrumb">Doctor &rsaquo; Patients &rsaquo; Add Patient</p>

      <?php if ($success): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= $error ?></div><?php endif; ?>

      <div class="form-card" style="max-width:700px;">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label>Patient Name</label>
              <input type="text" name="PatientName" class="form-control" placeholder="Full name" required>
            </div>
            <div class="form-group">
              <label>Gender</label>
              <select name="PatientGender" class="form-control" required>
                <option value="">-- Select --</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Age</label>
              <input type="number" name="PatientAge" class="form-control" placeholder="Age" min="1" max="120" required>
            </div>
            <div class="form-group">
              <label>Contact Number</label>
              <input type="number" name="PatientContno" class="form-control" placeholder="Mobile number" required>
            </div>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="PatientEmail" class="form-control" placeholder="patient@email.com">
          </div>
          <div class="form-group">
            <label>Address</label>
            <input type="text" name="PatientAdd" class="form-control" placeholder="Patient address">
          </div>
          <div class="form-group">
            <label>Medical Condition / Complaint</label>
            <input type="text" name="PatientMedhis" class="form-control" placeholder="e.g. Fever, headache">
          </div>
          <br>
          <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-user-plus"></i> Add Patient</button>
          <a href="manage-patient.php" class="btn btn-outline" style="margin-left:10px;">Cancel</a>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
