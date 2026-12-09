
<?php

require_once __DIR__ . '/hospital_auth.php';
require_once __DIR__ . '/../../config/db.php';

$hospitalId = (int) $_SESSION['hospital_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get appointment ID from the form
    $appointmentId = filter_input(
        INPUT_POST,
        'appointment_id',
        FILTER_VALIDATE_INT
    );

    // Check whether this appointment belongs to this hospital
    $checkSql = "SELECT appointment_id
                 FROM appointments
                 WHERE appointment_id = ?
                 AND hospital_id = ?
                 AND status = 'Approved'
                 AND vaccination_status = 'Pending'";

    $checkStmt = mysqli_prepare($con, $checkSql);

    mysqli_stmt_bind_param(
        $checkStmt,
        "ii",
        $appointmentId,
        $hospitalId
    );

    mysqli_stmt_execute($checkStmt);

    $checkResult = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($checkResult) > 0) {

        // Get today's date
        $vaccinationDate = date('Y-m-d');

        // Create vaccination record
        $insertSql = "INSERT INTO vaccination_records
                      (appointment_id, vaccination_date)
                      VALUES (?, ?)";

        $insertStmt = mysqli_prepare($con, $insertSql);

        mysqli_stmt_bind_param(
            $insertStmt,
            "is",
            $appointmentId,
            $vaccinationDate
        );

        if (mysqli_stmt_execute($insertStmt)) {

            // Update appointment vaccination status
            $updateSql = "UPDATE appointments
                          SET vaccination_status = 'Vaccinated',
                              status = 'Completed'
                          WHERE appointment_id = ?
                          AND hospital_id = ?";

            $updateStmt = mysqli_prepare($con, $updateSql);

            mysqli_stmt_bind_param(
                $updateStmt,
                "ii",
                $appointmentId,
                $hospitalId
            );

            mysqli_stmt_execute($updateStmt);

            header("Location: appointments.php");
            exit;

        } else {

            echo "Could not create vaccination record.";

        }

    } else {

        echo "Invalid appointment or appointment is not approved.";

    }
}

?>
