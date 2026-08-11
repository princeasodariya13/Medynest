<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_doctor_login();

$docId = $_SESSION['id'];
$totalPatients     = mysqli_num_rows(mysqli_query($con, "SELECT ID FROM tblpatient WHERE Docid='$docId'"));
$totalAppointments = mysqli_num_rows(mysqli_query($con, "SELECT id FROM appointment WHERE doctorId='$docId'"));
$pendingAppt       = mysqli_num_rows(mysqli_query($con, "SELECT id FROM appointment WHERE doctorId='$docId' AND doctorStatus=0"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Doctor Dashboard – MediHub</title>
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
      <h1 class="page-title">Doctor Dashboard</h1>
      <p class="breadcrumb">Doctor &rsaquo; Dashboard</p>

      <div class="stat-grid">
        <div class="stat-card">
          <div class="stat-icon green"><i class="fa fa-users"></i></div>
          <div class="stat-info">
            <h3><?= $totalPatients ?></h3>
            <p>My Patients</p>
            <a href="manage-patient.php" class="stat-link">View all →</a>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fa fa-calendar-check"></i></div>
          <div class="stat-info">
            <h3><?= $totalAppointments ?></h3>
            <p>Total Appointments</p>
            <a href="appointment-history.php" class="stat-link">View all →</a>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fa fa-clock"></i></div>
          <div class="stat-info">
            <h3><?= $pendingAppt ?></h3>
            <p>Pending Appointments</p>
            <a href="appointment-history.php" class="stat-link">View all →</a>
          </div>
        </div>
      </div>

      <!-- Recent Patients -->
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-users" style="color:#22c55e;margin-right:8px;"></i>My Recent Patients</h4>
          <a href="manage-patient.php" class="btn btn-primary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Name</th><th>Gender</th><th>Age</th><th>Contact</th><th>Condition</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php
            $sql = mysqli_query($con, "SELECT * FROM tblpatient WHERE Docid='$docId' ORDER BY ID DESC LIMIT 8");
            $i = 1;
            if (mysqli_num_rows($sql) > 0) {
                while ($row = mysqli_fetch_assoc($sql)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['PatientName']) . "</td>
                      <td>" . htmlspecialchars($row['PatientGender']) . "</td>
                      <td>" . htmlspecialchars($row['PatientAge']) . "</td>
                      <td>" . htmlspecialchars($row['PatientContno']) . "</td>
                      <td>" . htmlspecialchars($row['PatientMedhis']) . "</td>
                      <td>" . date('d M Y', strtotime($row['CreationDate'])) . "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No patients assigned yet</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
