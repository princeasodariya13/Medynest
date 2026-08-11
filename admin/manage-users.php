<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$users = mysqli_query($con, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Users – Admin | MediHub</title>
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
      <h1 class="page-title">Manage Users</h1>
      <p class="breadcrumb">Admin &rsaquo; User Accounts</p>
      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-user" style="color:#8b5cf6;margin-right:8px;"></i>Registered Patients (User Accounts)</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Full Name</th><th>Email</th><th>Gender</th><th>City</th><th>Registered</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($users) > 0) {
                while ($row = mysqli_fetch_assoc($users)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['fullName']) . "</td>
                      <td>" . htmlspecialchars($row['email']) . "</td>
                      <td>" . htmlspecialchars($row['gender']) . "</td>
                      <td>" . htmlspecialchars($row['city']) . "</td>
                      <td>" . date('d M Y', strtotime($row['regDate'])) . "</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;color:#64748b;padding:30px;'>No users registered</td></tr>";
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
