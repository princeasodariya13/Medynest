<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_doctor_login();

$docId = $_SESSION['id'];
$appointments = mysqli_query($con, "SELECT a.*, u.fullName, u.email FROM appointment a
                                    LEFT JOIN users u ON a.userId = u.id
                                    WHERE a.doctorId='$docId' ORDER BY a.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Appointment History – Doctor | MediHub</title>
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
      <p class="breadcrumb">Doctor &rsaquo; Appointment History</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-calendar-check" style="color:#00c6ff;margin-right:8px;"></i>Appointment Records</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Patient</th><th>Email</th><th>Specialization</th><th>Fees (₹)</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($appointments) > 0) {
                while ($row = mysqli_fetch_assoc($appointments)) {
                    $statusBadge = $row['doctorStatus'] == 1
                        ? '<span class="badge badge-success">Confirmed</span>'
                        : '<span class="badge badge-pending">Pending</span>';
                    $actionBtn = $row['doctorStatus'] == 0
                        ? "<a href='confirm-appointment.php?id={$row['id']}' class='btn btn-sm btn-success'><i class='fa fa-check'></i> Confirm</a>"
                        : '<span style="color:#64748b;font-size:.8rem;">Confirmed</span>';
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['fullName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['email'] ?? '') . "</td>
                      <td>" . htmlspecialchars($row['doctorSpecialization']) . "</td>
                      <td>₹" . htmlspecialchars($row['consultancyFees']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentDate']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentTime']) . "</td>
                      <td>{$statusBadge}</td>
                      <td>{$actionBtn}</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='9' style='text-align:center;color:#64748b;padding:30px;'>No appointments found</td></tr>";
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
