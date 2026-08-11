<?php
header('Content-Type: application/json');
include("includes/config.php");

$spec = mysqli_real_escape_string($con, $_GET['spec'] ?? '');
$result = mysqli_query($con, "SELECT id, doctorName, docFees FROM doctors WHERE specilization='$spec'");
$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}
echo json_encode($doctors);
?>
