
<?php

require_once 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get common information
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // NEW: CHECK IF EMAIL ALREADY EXISTS
    // Search for the email in both parents and hospitals tables
    $checkEmail = "SELECT email FROM parents WHERE email = ?
                   UNION
                   SELECT email FROM hospitals WHERE email = ?";

    $checkStmt = mysqli_prepare($con, $checkEmail);

    // Send the same email to both question marks
    mysqli_stmt_bind_param($checkStmt, "ss", $email, $email);

    mysqli_stmt_execute($checkStmt);

    $emailResult = mysqli_stmt_get_result($checkStmt);

    // If email is found, stop registration
    if (mysqli_num_rows($emailResult) > 0) {

        die("This email is already registered. Please use another email.");

    }

    // Close the email-check statement
    mysqli_stmt_close($checkStmt);

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


    // PARENT REGISTRATION
    if ($role === "parent") {

        $name = $_POST['parent-name'];
        $phone = $_POST['parent-phone'];
        $address = $_POST['parent-address'];

        $sql = "INSERT INTO parents
                (full_name, phone, address, email, password)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $name,
            $phone,
            $address,
            $email,
            $hashedPassword
        );

    }


    // HOSPITAL REGISTRATION
    elseif ($role === "hospital") {

        $name = $_POST['hospital-name'];
        $phone = $_POST['hospital-phone'];
        $address = $_POST['hospital-addr'];
        $location = $_POST['hospital-loc'];

        $sql = "INSERT INTO hospitals
                (hospital_name, phone, address, location, email, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $name,
            $phone,
            $address,
            $location,
            $email,
            $hashedPassword
        );

    }

    else {
        die("Invalid registration role.");
    }


    // Execute query
    if (mysqli_stmt_execute($stmt)) {

        header("Location: login.php");
        exit();

    } else {

        echo "Error: " . mysqli_stmt_error($stmt);

    }

} else {

    header("Location: signup.php");
    exit();

}

?>
