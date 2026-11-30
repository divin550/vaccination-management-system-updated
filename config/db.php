<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "vaccination_management_system";

$con = mysqli_connect($localhost, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

?>