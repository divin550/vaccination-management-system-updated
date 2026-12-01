<?php

require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "POST request received! <br>";

    $vname = $_POST["vname"];
    $vage = $_POST["vage"];
    $vdesc = $_POST["vdesc"];
    $vav = $_POST["vav"];


    $sql = "INSERT INTO vaccines
    (vaccine_name, recommended_age, description, availability)
    VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "ssss", $vname, $vage, $vdesc, $vav);

    if (mysqli_stmt_execute($stmt)) {

        header("Location: vaccines.php");
        exit();

    } else {

        echo "Execution error: " . mysqli_stmt_error($stmt);

    }

    mysqli_stmt_close($stmt);

} else {

    echo "Invalid request.";

}

?>