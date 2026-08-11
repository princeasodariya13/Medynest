<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_patient_login();

$userId  = $_SESSION['id'];
$records = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$userId' ORDER BY ID DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Medical History – MediHub</title>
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
      <h1 class="page-title">Medical History</h1>
      <p class="breadcrumb">Patient &rsaquo; Medical History</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-notes-medical" style="color:#00c6ff;margin-right:8px;"></i>Your Medical Records</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Blood Pressure</th><th>Blood Sugar</th><th>Weight</th><th>Temperature</th><th>Prescription</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($records) > 0) {
                while ($row = mysqli_fetch_assoc($records)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['BloodPressure']) . "</td>
                      <td>" . htmlspecialchars($row['BloodSugar']) . "</td>
                      <td>" . htmlspecialchars($row['Weight']) . " kg</td>
                      <td>" . htmlspecialchars($row['Temperature']) . "°F</td>
                      <td>" . nl2br(htmlspecialchars($row['MedicalPres'])) . "</td>
                      <td>" . date('d M Y', strtotime($row['CreationDate'])) . "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No medical history records found</td></tr>";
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
