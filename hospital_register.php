<?php
require_once 'config/db.php';

if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    $name = $_POST['parent-name'];
    $phone = $_POST['parent-phone'];
    $address = $_POST['parent-address'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO parents (full_name, phone, address, email, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $name, $phone, $address, $email, $hashedPassword);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php");
        exit();
        
    }else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

}else {
    header("Location: signup.php");
    exit();
}

?>