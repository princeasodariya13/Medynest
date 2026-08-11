<?php
session_start();
error_reporting(0);
include("include/config.php");
include("include/checklogin.php");
check_admin_login();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($con, "DELETE FROM doctors WHERE id='$id'");
    $_SESSION['msg'] = "Doctor deleted successfully.";
}
header("Location: manage-doctors.php");
exit();
?>
