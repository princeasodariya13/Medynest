<?php
function check_patient_login() {
    if (empty($_SESSION['login'])) {
        header("Location: ../login.php");
        exit();
    }
}
?>
