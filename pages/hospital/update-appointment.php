
<?php

require_once __DIR__ . '/hospital_auth.php';
require_once __DIR__ . '/../../config/db.php';

$hospitalId = (int) $_SESSION['hospital_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get appointment ID and selected status
    $appointmentId = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    // Check that the selected status is valid
    if ($status === 'Approved' || $status === 'Rejected') {

        $updateSql = "UPDATE appointments
                      SET status = ?
                      WHERE appointment_id = ?
                      AND hospital_id = ?
                      AND status = 'Pending'";

        $updateStmt = mysqli_prepare($con, $updateSql);

        mysqli_stmt_bind_param(
            $updateStmt,
            "sii",
            $status,
            $appointmentId,
            $hospitalId
        );

        mysqli_stmt_execute($updateStmt);

    }
    
    header("Location: appointments.php");
    exit;
}

?>
