<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_doctor_login();

$docId    = $_SESSION['id'];
$patients = mysqli_query($con, "SELECT * FROM tblpatient WHERE Docid='$docId' ORDER BY ID DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Patients – Doctor | MediHub</title>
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
      <h1 class="page-title">My Patients</h1>
      <p class="breadcrumb">Doctor &rsaquo; Patients</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-users" style="color:#22c55e;margin-right:8px;"></i>Patient List</h4>
          <a href="add-patient.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Patient</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Name</th><th>Gender</th><th>Age</th><th>Contact</th><th>Condition</th><th>Registered</th></tr>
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
                      <td>" . htmlspecialchars($row['PatientContno']) . "</td>
                      <td>" . htmlspecialchars($row['PatientMedhis']) . "</td>
                      <td>" . date('d M Y', strtotime($row['CreationDate'])) . "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No patients yet. <a href='add-patient.php'>Add your first patient!</a></td></tr>";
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
