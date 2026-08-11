<?php
session_start();
session_destroy();
header("Location: ../doctor/index.php");
exit();
?>
