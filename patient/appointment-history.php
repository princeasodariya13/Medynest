<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_patient_login();

$userId = $_SESSION['id'];
$appointments = mysqli_query($con, "SELECT a.*, d.doctorName, d.specilization
                                    FROM appointment a
                                    LEFT JOIN doctors d ON a.doctorId = d.id
                                    WHERE a.userId='$userId' ORDER BY a.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>My Appointments – MediHub</title>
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
      <h1 class="page-title">My Appointments</h1>
      <p class="breadcrumb">Patient &rsaquo; Appointment History</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-calendar-check" style="color:#00c6ff;margin-right:8px;"></i>Appointment History</h4>
          <a href="book-appointment.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Book New</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Specialization</th><th>Doctor</th><th>Fees (₹)</th><th>Date</th><th>Time</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($appointments) > 0) {
                while ($row = mysqli_fetch_assoc($appointments)) {
                    $status = $row['doctorStatus'] == 1
                        ? '<span class="badge badge-success">Confirmed</span>'
                        : '<span class="badge badge-pending">Pending</span>';
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['doctorSpecialization']) . "</td>
                      <td>" . htmlspecialchars($row['doctorName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['consultancyFees']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentDate']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentTime']) . "</td>
                      <td>{$status}</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No appointments found. <a href='book-appointment.php'>Book one now!</a></td></tr>";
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
