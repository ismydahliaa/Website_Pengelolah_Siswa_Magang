<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}


session_start();
session_destroy();
header("Location: login.php");
exit;
