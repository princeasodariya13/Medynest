<?php
function check_admin_login() {
    if (empty($_SESSION['admin_login'])) {
        header("Location: index.php");
        exit();
    }
}
?>
