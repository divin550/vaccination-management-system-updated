<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'hospital') {
    header("Location: ../../login.php");
    exit();
}

?>