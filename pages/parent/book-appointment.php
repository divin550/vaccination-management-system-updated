
<?php

require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/parent_auth.php";

$parentId = (int) $_SESSION['parent_id'];


// Check whether the form was submitted using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // 1. Receive form values

    $childId = filter_input(INPUT_POST, 'child_id', FILTER_VALIDATE_INT);
    $hospitalId = filter_input(INPUT_POST, 'hospital_id', FILTER_VALIDATE_INT);
    $vaccineId = filter_input(INPUT_POST, 'vaccine_id', FILTER_VALIDATE_INT);

    $appointmentDate = $_POST['appointment_date'] ?? '';
    $appointmentTime = $_POST['appointment_time'] ?? '';
    $note = trim($_POST['note'] ?? '');
    //     echo "<pre>";

    // var_dump($childId);
    // var_dump($hospitalId);
    // var_dump($vaccineId);
    // var_dump($appointmentDate);
    // var_dump($appointmentTime);

    // echo "</pre>";
    // exit;


    // 2. Validate required fields

    if (
        !$childId || $childId <= 0 ||
        !$hospitalId || $hospitalId <= 0 ||
        !$vaccineId || $vaccineId <= 0 ||
        empty($appointmentDate) ||
        empty($appointmentTime)
    ) {
        die("Please provide all required appointment details.");
    }


    // 3. Validate appointment date

    $dateObject = DateTime::createFromFormat('!Y-m-d', $appointmentDate);

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $appointmentDate ||
        $appointmentDate < date('Y-m-d')
    ) {
        die("Please select a valid appointment date.");
    }


    // 4. Validate appointment time

    $timeObject = DateTime::createFromFormat('!H:i', $appointmentTime);

    if (
        !$timeObject ||
        $timeObject->format('H:i') !== $appointmentTime
    ) {
        die("Please select a valid appointment time.");
    }


    // 5. Check whether the child belongs to this parent

    $checkChildSql = "SELECT child_id
                      FROM children
                      WHERE child_id = ?
                      AND parent_id = ?";

    $checkChildStmt = mysqli_prepare($con, $checkChildSql);

    mysqli_stmt_bind_param(
        $checkChildStmt,
        "ii",
        $childId,
        $parentId
    );

    mysqli_stmt_execute($checkChildStmt);

    $checkChildResult = mysqli_stmt_get_result($checkChildStmt);

    if (mysqli_num_rows($checkChildResult) === 0) {
        die("Invalid child selected.");
    }


    // 6. Check vaccine availability at the selected hospital

    $checkVaccineSql = "SELECT hv.id
                        FROM hospital_vaccines AS hv
                        INNER JOIN vaccines AS v
                        ON hv.vaccine_id = v.vaccine_id
                        WHERE hv.hospital_id = ?
                        AND hv.vaccine_id = ?
                        AND hv.available_quantity > 0
                        AND v.availability = 'Available'";

    $checkVaccineStmt = mysqli_prepare($con, $checkVaccineSql);

    mysqli_stmt_bind_param(
        $checkVaccineStmt,
        "ii",
        $hospitalId,
        $vaccineId
    );

    mysqli_stmt_execute($checkVaccineStmt);

    $checkVaccineResult = mysqli_stmt_get_result($checkVaccineStmt);

    if (mysqli_num_rows($checkVaccineResult) === 0) {
        die("This vaccine is not available at the selected hospital.");
    }


    // 7. Insert appointment into database

    $insertSql = "INSERT INTO appointments
                  (child_id, hospital_id, vaccine_id,
                   appointment_date, appointment_time, note)
                  VALUES (?, ?, ?, ?, ?, ?)";

    $insertStmt = mysqli_prepare($con, $insertSql);

    mysqli_stmt_bind_param(
        $insertStmt,
        "iiisss",
        $childId,
        $hospitalId,
        $vaccineId,
        $appointmentDate,
        $appointmentTime,
        $note
    );


    // 8. Execute the query

    if (mysqli_stmt_execute($insertStmt)) {

        header("Location: my-requests.php?success=1");
        exit;

    } else {

        die("Something went wrong while booking your appointment.");

    }

}

?>
