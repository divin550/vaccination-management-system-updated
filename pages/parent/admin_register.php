<?php
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminName = $_POST["name"];
    $adminEmail = $_POST["email"];
    $adminPhone = $_POST["phone"];
    $adminPassword = $_POST["password"];

    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

    $query = "INSERT INTO admin(full_name, email, phone, password)
              VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $adminName,
        $adminEmail,
        $adminPhone,
        $hashedPassword
    );

    // Execute query
    if (mysqli_stmt_execute($stmt)) {

        echo "Admin registered successfully!";

    } else {

        echo "Error: " . mysqli_stmt_error($stmt);

    }

    mysqli_stmt_close($stmt);

}
