<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$patients = mysqli_query($con, "SELECT p.*, d.doctorName FROM tblpatient p
                                 LEFT JOIN doctors d ON p.Docid = d.id
                                 ORDER BY p.ID DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Patients – Admin | MediHub</title>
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
      <h1 class="page-title">Manage Patients</h1>
      <p class="breadcrumb">Admin &rsaquo; Patients</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-users" style="color:#22c55e;margin-right:8px;"></i>All Patients</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Name</th><th>Gender</th><th>Age</th><th>Email</th><th>Doctor</th><th>Condition</th><th>Registered</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($patients) > 0) {
                while ($row = mysqli_fetch_assoc($patients)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['PatientName']) . "</td>
                      <td>" . htmlspecialchars($row['PatientGender']) . "</td>
                      <td>" . htmlspecialchars($row['PatientAge']) . "</td>
                      <td>" . htmlspecialchars($row['PatientEmail']) . "</td>
                      <td>" . htmlspecialchars($row['doctorName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['PatientMedhis']) . "</td>
                      <td>" . date('d M Y', strtotime($row['CreationDate'])) . "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='8' style='text-align:center;color:#64748b;padding:30px;'>No patients found</td></tr>";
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
