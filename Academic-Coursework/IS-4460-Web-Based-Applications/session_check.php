<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: /FINAL_project_yerke/login.php");
    exit;
}
?>
