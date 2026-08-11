<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$from = $to = $results = null;
if (isset($_POST['generate'])) {
    $from    = mysqli_real_escape_string($con, $_POST['from_date']);
    $to      = mysqli_real_escape_string($con, $_POST['to_date']);
    $results = mysqli_query($con, "SELECT a.*, d.doctorName, u.fullName
                                   FROM appointment a
                                   LEFT JOIN doctors d ON a.doctorId = d.id
                                   LEFT JOIN users u ON a.userId = u.id
                                   WHERE a.appointmentDate BETWEEN '$from' AND '$to'
                                   ORDER BY a.appointmentDate ASC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Date Reports – Admin | MediHub</title>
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
      <h1 class="page-title">Date-Range Reports</h1>
      <p class="breadcrumb">Admin &rsaquo; Reports</p>

      <div class="form-card" style="max-width:500px;margin-bottom:24px;">
        <form method="POST" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
          <div class="form-group" style="flex:1;">
            <label>From Date</label>
            <input type="date" name="from_date" class="form-control" required value="<?= $from ?? '' ?>">
          </div>
          <div class="form-group" style="flex:1;">
            <label>To Date</label>
            <input type="date" name="to_date" class="form-control" required value="<?= $to ?? '' ?>">
          </div>
          <button type="submit" name="generate" class="btn btn-primary"><i class="fa fa-chart-bar"></i> Generate</button>
        </form>
      </div>

      <?php if ($results !== null): ?>
      <div class="table-card">
        <div class="table-header">
          <h4>Appointments: <?= $from ?> to <?= $to ?> (<?= mysqli_num_rows($results) ?> records)</h4>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Specialization</th><th>Doctor</th><th>Patient</th><th>Fees</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if (mysqli_num_rows($results) > 0) {
                while ($row = mysqli_fetch_assoc($results)) {
                    $status = $row['doctorStatus'] == 1 ? '<span class="badge badge-success">Confirmed</span>' : '<span class="badge badge-pending">Pending</span>';
                    echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['doctorSpecialization']) . "</td>
                      <td>" . htmlspecialchars($row['doctorName'] ?? 'N/A') . "</td>
                      <td>" . htmlspecialchars($row['fullName'] ?? 'N/A') . "</td>
                      <td>₹" . htmlspecialchars($row['consultancyFees']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentDate']) . "</td>
                      <td>{$status}</td>
                    </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;color:#64748b;padding:30px;'>No records found in this date range</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php include("include/footer.php"); ?>
  </div>
</div>
<script src="../js/app.js"></script>
</body>
</html>
