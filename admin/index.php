<?php
session_start();

if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    header('Location: dashboard.php');
    exit();
}

header('Location: ../public/login.php?redirect=/admin/dashboard.php');
exit();
