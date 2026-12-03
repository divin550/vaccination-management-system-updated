<?php

session_start();


require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["parent_id"]) || $_SESSION["role"] !== "parent") {
    echo "<script>alert('Please log in as a parent first.'); window.location = '../login.php'</script>";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $parent_id = $_SESSION["parent_id"];
    $name = $_POST['child-name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['bg'];
    $weight = $_POST['wt'];
    $health_notes = $_POST['notes'];

    if ($weight === "") {
        $weight = null;
    }

    $sql = "INSERT INTO children
        (parent_id, full_name, date_of_birth, gender, blood_group, weight, health_notes)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "issssss",
        $parent_id,
        $name,
        $dob,
        $gender,
        $blood_group,
        $weight,
        $health_notes
    );
    if (mysqli_stmt_execute($stmt)) {

        header("Location: children.php");
        exit();
    } else {

        echo "Error: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Invalid request.";
}
