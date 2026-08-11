<?php
/**
 * PRODUCTION Database Configuration — InfinityFree
 *
 * HOW TO USE:
 * 1. Copy this file to your InfinityFree server as  includes/config.php
 *    (the sftp.json ignore rule blocks the local config.php from being
 *     overwritten, so you must upload this file manually the FIRST time).
 * 2. Fill in YOUR actual InfinityFree MySQL credentials below.
 * 3. Never commit this file with real credentials.
 *
 * Find your credentials in the InfinityFree control panel:
 *   MySQL Databases → your database → hostname / user / password
 */

define('DB_SERVER', 'sql_HOST_HERE');      // e.g. sql200.infinityfree.com
define('DB_USER',   'if0_XXXXXXXX');       // your InfinityFree DB username
define('DB_PASS',   'YOUR_DB_PASSWORD');   // your InfinityFree DB password
define('DB_NAME',   'if0_XXXXXXXX_hms');   // your database name

$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

if (!$con) {
    die("<h3 style='color:red;font-family:sans-serif;'>Database connection failed: "
        . mysqli_connect_error()
        . "<br>Check your InfinityFree MySQL credentials in includes/config.php</h3>");
}
mysqli_set_charset($con, 'utf8mb4');
?>
