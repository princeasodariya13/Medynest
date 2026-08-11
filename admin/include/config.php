<?php
// Shared config for admin panel - goes up one level to root includes
define('DB_SERVER', 'localhost');
define('DB_USER',   'root');
define('DB_PASS',   '');
define('DB_NAME',   'hospital');

$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
if (!$con) {
    die("<h3 style='color:red;font-family:sans-serif;'>DB Error: " . mysqli_connect_error() . "</h3>");
}
mysqli_set_charset($con, 'utf8mb4');
?>
