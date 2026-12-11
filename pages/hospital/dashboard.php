
<?php
require_once __DIR__ . '/hospital_auth.php';
require_once __DIR__ . '/../../config/db.php';

// Get the logged-in hospital ID
$hospital_id = $_SESSION['hospital_id'];


// 1. TODAY'S APPOINTMENTS
$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE hospital_id = ?
        AND appointment_date = CURDATE()";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $hospital_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$today_appointments = $data['total'];

mysqli_stmt_close($stmt);


// 2. WAITING FOR UPDATE
// These are appointment requests waiting for hospital approval
$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE hospital_id = ?
        AND status = 'Pending'";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $hospital_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$waiting_requests = $data['total'];

mysqli_stmt_close($stmt);


// 3. VACCINATED THIS MONTH
$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE hospital_id = ?
        AND vaccination_status = 'Vaccinated'
        AND MONTH(appointment_date) = MONTH(CURDATE())
        AND YEAR(appointment_date) = YEAR(CURDATE())";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $hospital_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$vaccinated_month = $data['total'];

mysqli_stmt_close($stmt);


// 4. TOTAL CHILDREN SERVED
// COUNT(DISTINCT) prevents counting the same child more than once
$sql = "SELECT COUNT(DISTINCT child_id) AS total
        FROM appointments
        WHERE hospital_id = ?
        AND vaccination_status = 'Vaccinated'";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $hospital_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$total_children = $data['total'];

mysqli_stmt_close($stmt);


// 5. FETCH TODAY'S APPOINTMENTS
$sql = "SELECT
            appointments.appointment_date,
            appointments.appointment_time,
            appointments.status,
            appointments.vaccination_status,
            children.full_name AS child_name,
            vaccines.vaccine_name
        FROM appointments

        INNER JOIN children
        ON appointments.child_id = children.child_id

        INNER JOIN vaccines
        ON appointments.vaccine_id = vaccines.vaccine_id

        WHERE appointments.hospital_id = ?
        AND appointments.appointment_date = CURDATE()

        ORDER BY appointments.appointment_time ASC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $hospital_id);
mysqli_stmt_execute($stmt);

$appointments = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="hospital" data-page="dashboard" data-title="Dashboard">

    <div data-include="sidebar-hospital"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <!-- DASHBOARD STATISTICS -->

            <div class="row g-3 mb-3">

                <!-- Today's appointments -->
                <div class="col-6 col-xl-3">
                    <div class="stat-card">

                        <span class="ic ic-butter">
                            <i class="bi bi-calendar-day"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $today_appointments; ?>
                            </div>

                            <small>Today's appointments</small>
                        </div>

                    </div>
                </div>


                <!-- Waiting for update -->
                <div class="col-6 col-xl-3">
                    <div class="stat-card">

                        <span class="ic ic-peach">
                            <i class="bi bi-hourglass-split"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $waiting_requests; ?>
                            </div>

                            <small>Waiting for update</small>
                        </div>

                    </div>
                </div>


                <!-- Vaccinated this month -->
                <div class="col-6 col-xl-3">
                    <div class="stat-card">

                        <span class="ic ic-sage">
                            <i class="bi bi-patch-check"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $vaccinated_month; ?>
                            </div>

                            <small>Vaccinated this month</small>
                        </div>

                    </div>
                </div>


                <!-- Total children served -->
                <div class="col-6 col-xl-3">
                    <div class="stat-card">

                        <span class="ic ic-sky">
                            <i class="bi bi-people"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $total_children; ?>
                            </div>

                            <small>Total children served</small>
                        </div>

                    </div>
                </div>

            </div>


            <!-- TODAY'S APPOINTMENTS -->

            <div class="panel">

                <h2>Today's appointments</h2>

                <?php if (mysqli_num_rows($appointments) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($appointments)) { ?>

                        <div class="upcoming">

                            <div class="date">

                                <?php
                                echo date("d", strtotime($row['appointment_date']));
                                ?>

                                <small>
                                    <?php
                                    echo date("M", strtotime($row['appointment_date']));
                                    ?>
                                </small>

                            </div>

                            <div class="flex-grow-1">

                                <strong>
                                    <?php
                                    echo htmlspecialchars($row['child_name']);
                                    ?>
                                    -
                                    <?php
                                    echo htmlspecialchars($row['vaccine_name']);
                                    ?>
                                </strong>

                                <div class="small">
                                    <?php
                                    echo date("h:i A", strtotime($row['appointment_time']));
                                    ?>
                                </div>

                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p class="text-muted mt-3">
                        No appointments scheduled for today.
                    </p>

                <?php } ?>


                <a href="appointments.php" class="btn btn-ls btn-sage mt-2">
                    Update statuses
                </a>

            </div>

        </main>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>

</body>

</html>

<?php
mysqli_stmt_close($stmt);
?>
