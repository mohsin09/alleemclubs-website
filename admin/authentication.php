<?php
session_start();

if (!isset($_SESSION['auth'])) {
    $_SESSION['auth_status'] = "Login to Access Dashboard";
    header("Location: login.php");
    exit();
}

if ($_SESSION['auth'] != "1") {
    $_SESSION['status'] = "You are not authorised as admin";
    header("Location: ../index.php");
    exit();
}
?>