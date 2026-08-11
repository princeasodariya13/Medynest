<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$doctors = mysqli_query($con, "SELECT * FROM doctors ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Doctors – Admin | MediHub</title>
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
      <h1 class="page-title">Manage Doctors</h1>
      <p class="breadcrumb">Admin &rsaquo; Doctors</p>

      <?php if (!empty($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
      <?php endif; ?>

      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-user-md" style="color:#00c6ff;margin-right:8px;"></i>All Doctors</h4>
          <a href="add-doctor.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Doctor</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Name</th><th>Specialization</th><th>Email</th><th>Contact</th><th>Fees (₹)</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($doctors) > 0) {
                while ($row = mysqli_fetch_assoc($doctors)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['doctorName']) . "</td>
                      <td><span class='badge badge-info'>" . htmlspecialchars($row['specilization']) . "</span></td>
                      <td>" . htmlspecialchars($row['docEmail']) . "</td>
                      <td>" . htmlspecialchars($row['contactno']) . "</td>
                      <td>₹" . htmlspecialchars($row['docFees']) . "</td>
                      <td>
                        <a href='edit-doctor.php?id={$row['id']}' class='btn btn-sm btn-outline'><i class='fa fa-edit'></i> Edit</a>
                        <a href='delete-doctor.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this doctor?')\"><i class='fa fa-trash'></i></a>
                      </td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No doctors found. <a href='add-doctor.php'>Add one!</a></td></tr>";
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
