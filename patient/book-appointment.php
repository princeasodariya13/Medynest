<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_patient_login();

$success = $error = '';
$userId  = $_SESSION['id'];

if (isset($_POST['submit'])) {
    $spec   = mysqli_real_escape_string($con, $_POST['specialization']);
    $docId  = (int)$_POST['doctorId'];
    $date   = mysqli_real_escape_string($con, $_POST['appointmentDate']);
    $time   = mysqli_real_escape_string($con, $_POST['appointmentTime']);

    // Get doctor fees
    $dr = mysqli_query($con, "SELECT docFees FROM doctors WHERE id='$docId'");
    $drRow = mysqli_fetch_assoc($dr);
    $fees  = $drRow['docFees'] ?? 0;

    $sql = mysqli_query($con, "INSERT INTO appointment(doctorSpecialization,doctorId,userId,consultancyFees,appointmentDate,appointmentTime,userStatus,doctorStatus)
                               VALUES('$spec','$docId','$userId','$fees','$date','$time',1,0)");
    if ($sql) {
        $success = "Appointment booked successfully!";
    } else {
        $error = "Booking failed. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Book Appointment – MediHub</title>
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
      <h1 class="page-title">Book Appointment</h1>
      <p class="breadcrumb">Patient &rsaquo; Book Appointment</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= $error ?></div>
      <?php endif; ?>

      <div class="form-card" style="max-width:600px;">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label>Specialization</label>
              <select name="specialization" class="form-control" id="specializationSelect" required onchange="loadDoctors(this.value)">
                <option value="">-- Select Specialization --</option>
                <?php
                $specs = mysqli_query($con, "SELECT * FROM doctorspecilization ORDER BY specilization");
                while ($s = mysqli_fetch_assoc($specs)) {
                    echo "<option value='" . htmlspecialchars($s['specilization']) . "'>" . htmlspecialchars($s['specilization']) . "</option>";
                }
                ?>
              </select>
            </div>
            <div class="form-group">
              <label>Select Doctor</label>
              <select name="doctorId" class="form-control" id="doctorSelect" required>
                <option value="">-- Select doctor --</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Appointment Date</label>
              <input type="date" name="appointmentDate" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label>Appointment Time</label>
              <input type="time" name="appointmentTime" class="form-control" required>
            </div>
          </div>
          <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-calendar-plus"></i> Book Appointment</button>
        </form>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
<script>
function loadDoctors(spec) {
  if (!spec) { document.getElementById('doctorSelect').innerHTML = '<option value="">-- Select doctor --</option>'; return; }
  fetch('../get_doctors.php?spec=' + encodeURIComponent(spec))
    .then(r => r.json())
    .then(data => {
      let s = '<option value="">-- Select doctor --</option>';
      data.forEach(d => { s += `<option value="${d.id}">Dr. ${d.doctorName} (₹${d.docFees})</option>`; });
      document.getElementById('doctorSelect').innerHTML = s;
    });
}
</script>
</body>
</html>
