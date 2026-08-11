<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

// Fetch stats
$totalDoctors = mysqli_num_rows(mysqli_query($con, "SELECT id FROM doctors"));
$totalPatients = mysqli_num_rows(mysqli_query($con, "SELECT ID FROM tblpatient"));
$totalAppointments = mysqli_num_rows(mysqli_query($con, "SELECT id FROM appointment"));
$totalUsers = mysqli_num_rows(mysqli_query($con, "SELECT id FROM users"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard – MediHub</title>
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
      <h1 class="page-title">Admin Dashboard</h1>
      <p class="breadcrumb">Admin &rsaquo; Dashboard</p>

      <!-- Stat Cards -->
      <div class="stat-grid">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fa fa-user-md"></i></div>
          <div class="stat-info">
            <h3><?= $totalDoctors ?></h3>
            <p>Total Doctors</p>
            <a href="manage-doctors.php" class="stat-link">View all →</a>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fa fa-users"></i></div>
          <div class="stat-info">
            <h3><?= $totalPatients ?></h3>
            <p>Total Patients</p>
            <a href="manage-patient.php" class="stat-link">View all →</a>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fa fa-calendar-check"></i></div>
          <div class="stat-info">
            <h3><?= $totalAppointments ?></h3>
            <p>Total Appointments</p>
            <a href="appointment-history.php" class="stat-link">View all →</a>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fa fa-user"></i></div>
          <div class="stat-info">
            <h3><?= $totalUsers ?></h3>
            <p>Registered Users</p>
            <a href="manage-users.php" class="stat-link">View all →</a>
          </div>
        </div>
      </div>

      <!-- Recent Appointments -->
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-calendar-check" style="color:#00c6ff;margin-right:8px;"></i>Recent Appointments</h4>
          <a href="appointment-history.php" class="btn btn-primary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#</th><th>Specialization</th><th>Doctor</th><th>Patient</th><th>Date</th><th>Time</th><th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $sql = mysqli_query($con, "SELECT a.id, a.doctorSpecialization, a.appointmentDate, a.appointmentTime,
                                        d.doctorName, u.fullName, a.doctorStatus
                                      FROM appointment a
                                      LEFT JOIN doctors d ON a.doctorId = d.id
                                      LEFT JOIN users u ON a.userId = u.id
                                      ORDER BY a.id DESC LIMIT 8");
            $i = 1;
            if (mysqli_num_rows($sql) > 0) {
                while ($row = mysqli_fetch_assoc($sql)) {
                    $status = $row['doctorStatus'] == 1
                        ? '<span class="badge badge-success">Confirmed</span>'
                        : '<span class="badge badge-pending">Pending</span>';
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['doctorSpecialization']) . "</td>
                      <td>" . htmlspecialchars($row['doctorName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['fullName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['appointmentDate']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentTime']) . "</td>
                      <td>{$status}</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No appointments found</td></tr>";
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
