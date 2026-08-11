<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_doctor_login();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($con, "UPDATE appointment SET doctorStatus=1 WHERE id='$id'");
}
header("Location: appointment-history.php");
exit();
?>
