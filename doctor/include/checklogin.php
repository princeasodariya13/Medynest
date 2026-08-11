<?php
function check_doctor_login() {
    if (empty($_SESSION['dlogin'])) {
        header("Location: index.php");
        exit();
    }
}
?>
