<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$logs = mysqli_query($con, "SELECT dl.*, d.doctorName FROM doctorslog dl
                             LEFT JOIN doctors d ON dl.uid = d.id
                             ORDER BY dl.id DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Doctor Logs – Admin | MediHub</title>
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
      <h1 class="page-title">Doctor Login Logs</h1>
      <p class="breadcrumb">Admin &rsaquo; Reports &rsaquo; Doctor Logs</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-file-lines" style="color:#00c6ff;margin-right:8px;"></i>Doctor Login History</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Doctor Name</th><th>Email</th><th>IP</th><th>Login Time</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($logs) > 0) {
                while ($row = mysqli_fetch_assoc($logs)) {
                    $status = $row['status'] == 1
                        ? '<span class="badge badge-success">Success</span>'
                        : '<span class="badge badge-danger">Failed</span>';
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['doctorName'] ?? 'Unknown') . "</td>
                      <td>" . htmlspecialchars($row['docEmail']) . "</td>
                      <td>" . htmlspecialchars($row['userip']) . "</td>
                      <td>" . htmlspecialchars($row['loginTime']) . "</td>
                      <td>{$status}</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;color:#64748b;padding:30px;'>No logs found</td></tr>";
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
