<?php
session_start();
session_destroy();

// Redirect ke halaman login utama (bukan admin/login.php)
header("Location: ../login.php");
exit();
?>