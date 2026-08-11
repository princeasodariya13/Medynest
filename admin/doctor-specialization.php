<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$success = $error = '';
if (isset($_POST['add'])) {
    $spec = trim($_POST['specilization']);
    if ($spec) {
        $check = mysqli_query($con, "SELECT id FROM doctorspecilization WHERE specilization='$spec'");
        if (mysqli_num_rows($check) > 0) {
            $error = "This specialization already exists.";
        } else {
            mysqli_query($con, "INSERT INTO doctorspecilization(specilization) VALUES('$spec')");
            $success = "Specialization added successfully!";
        }
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM doctorspecilization WHERE id='$id'");
    header("Location: doctor-specialization.php");
    exit();
}

$specs = mysqli_query($con, "SELECT * FROM doctorspecilization ORDER BY specilization");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Doctor Specializations – Admin | MediHub</title>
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
      <h1 class="page-title">Doctor Specializations</h1>
      <p class="breadcrumb">Admin &rsaquo; Specializations</p>

      <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

      <div class="form-card" style="max-width:500px;margin-bottom:24px;">
        <h4 style="margin-bottom:18px;">Add New Specialization</h4>
        <form method="POST" style="display:flex;gap:12px;">
          <input type="text" name="specilization" class="form-control" placeholder="e.g. Oncologist" required>
          <button type="submit" name="add" class="btn btn-primary" style="white-space:nowrap;"><i class="fa fa-plus"></i> Add</button>
        </form>
      </div>

      <div class="table-card">
        <div class="table-header">
          <h4><i class="fa fa-stethoscope" style="color:#00c6ff;margin-right:8px;"></i>All Specializations</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Specialization</th><th>Added On</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($specs) > 0) {
                while ($row = mysqli_fetch_assoc($specs)) {
                    echo "<tr>
                      <td>{$i}</td>
                      <td><span class='badge badge-info'>" . htmlspecialchars($row['specilization']) . "</span></td>
                      <td>" . date('d M Y', strtotime($row['creationDate'])) . "</td>
                      <td>
                        <a href='doctor-specialization.php?delete={$row['id']}' class='btn btn-sm btn-danger'
                           onclick=\"return confirm('Delete this specialization?')\">
                          <i class='fa fa-trash'></i> Delete
                        </a>
                      </td>
                    </tr>";
                    $i++;
                }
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
