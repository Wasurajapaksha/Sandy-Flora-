<?php
session_start();

// Destroy the admin session
unset($_SESSION['admin']);
session_destroy();

// riderect to Home page 
header("Location: ../index.php");
exit();
?>